<?php

namespace Enums;

enum CacheKey: string
{
    case PASSWORD_RESET_HASH = 'password_reset_hash';
    case GAME_LINKS = 'game_links';
    case PROMO_BANNER = 'promo_banner';

    public static function values()
    {
        return array_column(self::cases(), 'value');
    }
}
