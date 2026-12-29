<?php

namespace App\Exceptions;

/**
 * ログイン試行制限に達したことを New Relic の error.class で識別するための例外。
 */
class LoginThrottledException extends \RuntimeException
{
}
