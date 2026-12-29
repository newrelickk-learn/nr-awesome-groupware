<?php

namespace App\Exceptions;

use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * 検索結果が異常に多い（SQLi の疑い）ことを New Relic の error.class で識別するための例外。
 */
class SuspiciousSearchResultException extends HttpException
{
    public function __construct()
    {
        parent::__construct(500, 'Result set too large');
    }
}
