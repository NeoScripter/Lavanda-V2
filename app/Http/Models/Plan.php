<?php

namespace Http\Models;

use DB\Cortex;
use DB\SQL\Schema;
use Enums\PlanSlug;

class Plan extends Cortex
{
    function __construct()
    {
        parent::__construct();

        $this->onget('discountable_price', function ($self) {
            if ($self->slug !== PlanSlug::PERSONAL->value) {
                return $self->price;
            }

            $is_discount_applied = promo_banner_state();

            if (! $is_discount_applied) {
                return $self->price;
            }

            return intdiv($self->price, 100) * 80;
        });
    }

    protected $fieldConf = [
        'slug' => [
            'type' => Schema::DT_VARCHAR512,
            'nullable' => false,
        ],
        'is_active' => [
            'type' => Schema::DT_BOOLEAN,
            'nullable' => false,
            'default' => true,
        ],
        'price' => [
            'type' => Schema::DT_INT8,
            'nullable' => false,
        ],
        'created_at' => [
            'type' => Schema::DT_DATE,
            'nullable' => false,
            'default' => Schema::DF_CURRENT_TIMESTAMP,
        ],
    ];

    protected $db = 'DB', $table = 'plans';
}
