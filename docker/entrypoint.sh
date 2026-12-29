#!/bin/bash
set -e

: "${NEW_RELIC_LICENSE_KEY:=}"
: "${NEW_RELIC_APP_NAME:=nr-awesome-groupware}"
: "${NEW_RELIC_COLLECTOR_HOST:=collector.newrelic.com}"

export NEW_RELIC_LICENSE_KEY
export NEW_RELIC_APP_NAME
export NEW_RELIC_COLLECTOR_HOST

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# New Relic ini を環境変数から生成
envsubst '${NEW_RELIC_LICENSE_KEY} ${NEW_RELIC_APP_NAME} ${NEW_RELIC_COLLECTOR_HOST}' \
    < /usr/local/etc/php/conf.d/zz-newrelic-env.ini.template \
    > /usr/local/etc/php/conf.d/zz-newrelic-env.ini

# New Relic デーモンを事前起動（複数ワーカーの競合防止）
mkdir -p /var/log/newrelic /run
/usr/bin/newrelic-daemon \
    --address @newrelic \
    --pidfile /run/newrelic-daemon.pid \
    --logfile /var/log/newrelic/newrelic-daemon.log \
    --loglevel info \
    --wait-for-port 10s \
    || echo "newrelic-daemon failed to start (continuing without it)"

# MySQL 待機（最大60秒）
php -r '
$host = getenv("DB_HOST") ?: "db-base";
$port = (int)(getenv("DB_PORT") ?: 3306);
for ($i = 0; $i < 30; $i++) {
    $conn = @fsockopen($host, $port, $errno, $errstr, 1);
    if ($conn) { fclose($conn); exit(0); }
    sleep(2);
}
exit(1);
' && echo "DB ready" || echo "DB wait timed out, continuing"

php artisan migrate --force --seed || echo "migrate/seed failed (continuing)"

# public/storage シンボリックリンク。アバター表示等が Storage::url() 経由で
# /storage/... を参照するため必要（なければ artisan storage:link を忘れた状態になる）。
[ -L /var/www/html/public/storage ] || php artisan storage:link || echo "storage:link failed (continuing)"

php artisan config:cache
php artisan route:cache
php artisan view:cache

# artisan コマンドがrootで実行したファイルの権限を再設定
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

exec /usr/local/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
