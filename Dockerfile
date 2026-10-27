# New Relic PHP エージェントは x86_64 のみ提供されているため linux/amd64 に固定する
# ビルドコンテキストは nr-awesome-groupware-work/ を想定。
# docker-compose.yml の build.context: .. で指定する。
FROM --platform=linux/amd64 php:8.4-cli AS base

ARG NEWRELIC_AGENT_VERSION=12.12.0.41

WORKDIR /var/www/html

RUN apt-get update && apt-get install -y --no-install-recommends \
        git curl zip unzip gettext-base \
        default-mysql-client libpng-dev \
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
    && npm run build

COPY nr-awesome-groupware/docker/newrelic-env.ini.template /usr/local/etc/php/conf.d/zz-newrelic-env.ini.template
COPY nr-awesome-groupware/docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 8080

# ---- app-base: NRエージェントのみ、カスタム計装なし ----
FROM base AS app-base
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]

# ---- app-attrs: ext-lv1 (Transactionカスタム属性) ----
FROM base AS app-attrs
RUN composer config repositories.nr-transaction-attrs \
        '{"type":"path","url":"./nr-ext-packages/nr-transaction-attrs","options":{"symlink":false}}' \
    && composer require newrelickk-learn/nr-transaction-attrs:@dev \
        --no-interaction --no-scripts --optimize-autoloader
ENV NR_EXTENSION_PROVIDERS="NrTransactionAttrs\\NrTransactionAttrsServiceProvider"
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]

# ---- app-security: ext-lv2 (カスタムイベント + lv1) ----
FROM base AS app-security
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
