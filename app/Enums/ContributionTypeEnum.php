<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;

/**
 * @method static self capital()
 * @method static self noncapital()
 */
final class ContributionTypeEnum extends Enum
{
    protected static function labels()
    {
        return [
            'capital' => __('contribution.capital'),
            'noncapital' => __('contribution.noncapital'),
        ];
    }
}
