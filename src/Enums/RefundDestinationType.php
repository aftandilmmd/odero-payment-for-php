<?php

namespace Aftandilmmd\OderoPayment\Enums;

enum RefundDestinationType: string
{
    case Card = 'CARD';
    case Wallet = 'WALLET';

    public function label(): string
    {
        return match ($this) {
            self::Card => 'Kart',
            self::Wallet => 'Cüzdan',
        };
    }

    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
