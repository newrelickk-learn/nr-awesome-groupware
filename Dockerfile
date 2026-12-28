# New Relic PHP エージェントは x86_64 のみ提供されているため linux/amd64 に固定する
# ビルドコンテキストは nr-awesome-groupware-work/ を想定。
# ベースイメージはダイジェストで固定する。同じタグが更新されても（--pull でも）同じイメージになり、
# 下の apt-get の層のビルドキャッシュが使える（外部に出られない環境でのビルドのため）。
# 更新するときは `docker buildx imagetools inspect php:<tag>` の Digest に差し替える。
FROM --platform=linux/amd64 php:8.5.10-fpm@sha256:cb0c75f188ef0a029e9c7f20a473cefac67e1e9fe3d257ed130fec141e95e244 AS base

ARG NEWRELIC_AGENT_VERSION=12.12.0.41
# Mac(arm64)でlinux/amd64イメージをビルドする際のesbuildクラッシュ回避用
# make build-mac から --build-arg ESBUILD_WORKER_THREADS=0 として渡す
ARG ESBUILD_WORKER_THREADS=

WORKDIR /var/www/html

RUN apt-get update && apt-get install -y --no-install-recommends \
        git curl zip unzip gettext-base \
        clang make \
        default-mysql-client libpng-dev \
        nginx python3 python3-pip \
        nodejs npm \
    && CC=clang MAKEFLAGS="-j1" docker-php-ext-install pdo pdo_mysql \
    && pip3 install --break-system-packages supervisor \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# composer は getcomposer.org への curl (証明書エラーになる環境がある) を避け、公式イメージから取得する
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# --- New Relic PHP エージェント ---
RUN set -eux; \
    curl -L "https://download.newrelic.com/php_agent/archive/${NEWRELIC_AGENT_VERSION}/newrelic-php5-${NEWRELIC_AGENT_VERSION}-linux.tar.gz" \
        | tar -C /tmp -zx; \
    export NR_INSTALL_USE_CP_NOT_LN=1; \
    export NR_INSTALL_SILENT=1; \
    /tmp/newrelic-php5-*/newrelic-install install; \
    rm -rf /tmp/newrelic-php5-*

# 依存はコードより先に入れる: コードだけの変更では、この 2 つの層はビルドキャッシュから使われ、
# パッケージをダウンロードし直さない（composer.lock / package-lock.json を変えたときだけ取得する）。
COPY nr-awesome-groupware/composer.json nr-awesome-groupware/composer.lock /var/www/html/
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction
COPY nr-awesome-groupware/package.json nr-awesome-groupware/package-lock.json /var/www/html/
RUN npm ci
# Mac上でビルドした場合 esbuild の darwin バイナリが入りLinux内でクラッシュする。
# Linux x86_64 用バイナリを強制インストールして上書きする。
RUN node node_modules/esbuild/install.js

# コンテキストルート(nr-awesome-groupware-work/)からアプリとパッケージを配置
# (vendor/ と node_modules/ は Dockerfile.dockerignore で除外し、上で入れたものを使う)
COPY nr-awesome-groupware/ /var/www/html/
COPY nr-php-security-extension/packages/ /var/www/html/nr-ext-packages/

# dump-autoload が post-autoload-dump（package:discover）も実行する
RUN composer dump-autoload --no-dev --optimize \
    && ESBUILD_WORKER_THREADS=${ESBUILD_WORKER_THREADS} npm run build \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && mkdir -p /var/log/nginx \
    && touch /var/log/nginx/access.log /var/log/nginx/error.log

# VOLUME宣言をchownの後に置くことで、初回マウント時にwww-data所有のパーミッションが引き継がれる
VOLUME ["/var/www/html/storage/app"]

# php-fpm: 10並列リクエストに対応するためworker数を増やす
RUN sed -i \
    -e 's/pm.max_children = 5/pm.max_children = 20/' \
    -e 's/pm.max_spare_servers = 3/pm.max_spare_servers = 10/' \
    /usr/local/etc/php-fpm.d/www.conf

# 件数の多い一覧でもHTMLを組み立てきれるように、既定の128Mから引き上げる
RUN echo 'memory_limit = 512M' > /usr/local/etc/php/conf.d/zz-memory-limit.ini

COPY nr-awesome-groupware/docker/nginx.conf /etc/nginx/sites-available/default
COPY nr-awesome-groupware/docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY nr-awesome-groupware/docker/newrelic-env.ini.template /usr/local/etc/php/conf.d/zz-newrelic-env.ini.template
COPY nr-awesome-groupware/docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80

# ---- app-base: NRエージェントのみ、カスタム計装なし ----
FROM base AS app-base
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]

# ---- app-ext-lv1: ext-lv1 (Transactionカスタム属性) ----
FROM base AS app-ext-lv1
RUN composer config repositories.nr-transaction-attrs \
        '{"type":"path","url":"./nr-ext-packages/nr-transaction-attrs","options":{"symlink":false}}' \
    && composer require newrelickk-learn/nr-transaction-attrs:@dev \
        --no-interaction --no-scripts --optimize-autoloader
ENV NR_EXTENSION_PROVIDERS="NrTransactionAttrs\\NrTransactionAttrsServiceProvider"
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]

# ---- app-ext-lv2: ext-lv2 (カスタムイベント + lv1) ----
FROM base AS app-ext-lv2
RUN composer config repositories.nr-transaction-attrs \
        '{"type":"path","url":"./nr-ext-packages/nr-transaction-attrs","options":{"symlink":false}}' \
    && composer config repositories.nr-security-events \
        '{"type":"path","url":"./nr-ext-packages/nr-security-events","options":{"symlink":false}}' \
    && composer require \
        newrelickk-learn/nr-transaction-attrs:@dev \
        newrelickk-learn/nr-security-events:@dev \
        --no-interaction --no-scripts --optimize-autoloader
ENV NR_EXTENSION_PROVIDERS="NrTransactionAttrs\\NrTransactionAttrsServiceProvider,NrSecurityEvents\\NrSecurityEventsServiceProvider"
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
