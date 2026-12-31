<?php

namespace App\Exceptions;

use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * 管理者権限のないアクセスを断ったことを New Relic の error.class で識別するための例外。
 * アプリが正しく断った結果なので、error.expected = true として送る。
 */
class AdminRequiredException extends HttpException
{
    public function __construct()
    {
        parent::__construct(403, '管理者権限が必要です');
    }
}
