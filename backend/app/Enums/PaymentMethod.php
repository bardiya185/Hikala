<?php

namespace App\Enums;

/**
 * 💳 Payment Method Enumeration
 */
enum PaymentMethod: string
{
    case ONLINE            = 'online';              // Online gateway
    case CASH_ON_DELIVERY  = 'cash_on_delivery';    // Pay at delivery
    case WALLET            = 'wallet';              // In-app wallet

    public function label(): string
    {
        return match($this) {
            self::ONLINE           => 'پرداخت آنلاین',
            self::CASH_ON_DELIVERY => 'پرداخت در محل',
            self::WALLET           => 'کیف پول',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::ONLINE           => '💳',
            self::CASH_ON_DELIVERY => '💵',
            self::WALLET           => '👛',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}