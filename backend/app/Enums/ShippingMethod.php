<?php

namespace App\Enums;

/**
 * 🚚 Shipping Method
 * 
 * Method selected by customer at checkout (with cost)
 */
enum ShippingMethod: string
{
    case STANDARD = 'standard';
    case EXPRESS  = 'express';
    case FREE     = 'free';


    public function label(): string
    {
        return match($this) {
            self::STANDARD => 'ارسال استاندارد',
            self::EXPRESS  => 'ارسال اکسپرس',
            self::FREE     => 'ارسال رایگان',
        };
    }

    public function estimatedDays(): string
    {
        return match($this) {
            self::STANDARD => '۵ تا ۷ روز',
            self::EXPRESS  => '۲ تا ۳ روز',
            self::FREE     => '۷ تا ۱۰ روز',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::STANDARD => 'blue',
            self::EXPRESS  => 'purple',
            self::FREE     => 'green',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}