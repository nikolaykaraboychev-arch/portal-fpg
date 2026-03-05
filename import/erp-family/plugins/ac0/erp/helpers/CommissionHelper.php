<?php namespace Ac0\Erp\Helpers;


class CommissionHelper
{
    public static function calculateCommission(float $amount, float $percent): float
    {
        return round($amount * $percent / 100, 2);
    }

}
