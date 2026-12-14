<?php

declare(strict_types=1);

namespace Http\Controllers\Admin\CRUD;

use Cache;
use Enums\AppEnv;
use Enums\CacheKey;
use Http\Controller;
use Traits\RequiresAdminRights;

class PromoBannerController extends Controller
{
    use RequiresAdminRights;

    public function __invoke(\Base $hive)
    {
        if (! AppEnv::is(AppEnv::TESTING)) {
            check_csrf($hive->POST);
        }

        $request = $hive->POST['shown'];

        $file = fopen(APP_DIR . '/ui/data/models/promo-banner.txt', "w");
        fwrite($file, $request);

        $cache = Cache::instance();

        if ($cache->exists(CacheKey::PROMO_BANNER->value)) {
            $cache->clear(CacheKey::PROMO_BANNER->value);
        }

        $hive->reroute($hive->alias('dashboard'));
    }
}
