# New Relic PHP エージェントは x86_64 のみ提供されているため linux/amd64 に固定する
# ビルドコンテキストは nr-awesome-groupware-work/ を想定。
FROM --platform=linux/amd64 php:8.5.10-fpm AS base

ARG NEWRELIC_AGENT_VERSION=12.12.0.41

WORKDIR /var/www/html

RUN apt-get update && apt-get install -y --no-install-recommends \
        git curl zip unzip gettext-base \
        default-mysql-client libpng-dev \
        nginx supervisor \
        nodejs npm \
    && docker-php-ext-install pdo pdo_mysql \
    && curl -sLS https://getcomposer.org/installer | php -- --install-dir=/usr/bin/ --filename=composer \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# --- New Relic PHP エージェント ---
RUN set -eux; \
    curl -L "https://download.newrelic.com/php_agent/archive/${NEWRELIC_AGENT_VERSION}/newrelic-php5-${NEWRELIC_AGENT_VERSION}-linux.tar.gz" \
        | tar -C /tmp -zx; \
    export NR_INSTALL_USE_CP_NOT_LN=1; \
    export NR_INSTALL_SILENT=1; \
    /tmp/newrelic-php5-*/newrelic-install install; \
    rm -rf /tmp/newrelic-php5-*

# コンテキストルート(nr-awesome-groupware-work/)からアプリとパッケージを配置
COPY nr-awesome-groupware/ /var/www/html/
COPY nr-php-security-extension/packages/ /var/www/html/nr-ext-packages/

RUN composer install --no-dev --optimize-autoloader \
    && npm ci \
    && npm run build \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && mkdir -p /var/log/nginx \
    && touch /var/log/nginx/access.log /var/log/nginx/error.log

# php-fpm: 10並列リクエストに対応するためworker数を増やす
RUN sed -i \
    -e 's/pm.max_children = 5/pm.max_children = 20/' \
    -e 's/pm.max_spare_servers = 3/pm.max_spare_servers = 10/' \
    /usr/local/etc/php-fpm.d/www.conf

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

# ---- app-ext-lv2: ext-lv2 (カスタムイベント + lv1 + AuthzRadar) ----
FROM base AS app-ext-lv2
RUN composer config repositories.nr-transaction-attrs \
        '{"type":"path","url":"./nr-ext-packages/nr-transaction-attrs","options":{"symlink":false}}' \
    && composer config repositories.nr-security-events \
        '{"type":"path","url":"./nr-ext-packages/nr-security-events","options":{"symlink":false}}' \
    && composer require \
        newrelickk-learn/nr-transaction-attrs:@dev \
        newrelickk-learn/nr-security-events:@dev \
        photographed/nr-authz-radar:dev-main \
        --no-interaction --no-scripts --optimize-autoloader
ENV NR_EXTENSION_PROVIDERS="NrTransactionAttrs\\NrTransactionAttrsServiceProvider,NrSecurityEvents\\NrSecurityEventsServiceProvider"
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
