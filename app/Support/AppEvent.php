<?php

namespace App\Support;

use NrSecurityEvents\AppEvent as ExtensionAppEvent;

/**
 * 攻撃の記録（AppEvent）の入り口。各画面は、必ずここから呼ぶ。
 *
 * 記録の本体は、任意で追加する nr-security-events パッケージにある。
 * 入っていない環境では何もしないので、呼ぶ側で有無を確かめる必要はない。
 */
class AppEvent
{
    public static function enabled(): bool
    {
        return class_exists(ExtensionAppEvent::class);
    }

    public static function record(string $type, string $severity, array $attrs = []): void
    {
        if (self::enabled()) {
            ExtensionAppEvent::record($type, $severity, $attrs);
        }
    }

    public static function looksMalicious(string $value, string $type): bool
    {
        return self::enabled() && ExtensionAppEvent::looksMalicious($value, $type);
    }
}
