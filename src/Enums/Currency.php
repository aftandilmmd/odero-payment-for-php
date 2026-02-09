<?php

namespace Aftandilmmd\OderoPayment\Enums;

enum Currency: string
{
    case Azn = 'AZN';
    case Try = 'TRY';
    case Eur = 'EUR';
    case Usd = 'USD';

    public function label(): string
    {
        return match ($this) {
            self::Azn => 'Azerbaycan Manatı',
            self::Try => 'Türk Lirası',
            self::Eur => 'Euro',
            self::Usd => 'ABD Doları',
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
