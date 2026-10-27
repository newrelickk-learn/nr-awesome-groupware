<?php

use App\Providers\AppServiceProvider;

$providers = [AppServiceProvider::class];

// NR_EXTENSION_PROVIDERS にカンマ区切りでServiceProviderクラス名を指定すると注入される
// 例: NrTransactionAttrs\NrTransactionAttrsServiceProvider
foreach (array_filter(explode(',', env('NR_EXTENSION_PROVIDERS', ''))) as $provider) {
    if (class_exists($provider)) {
        $providers[] = $provider;
    }
}

return $providers;
