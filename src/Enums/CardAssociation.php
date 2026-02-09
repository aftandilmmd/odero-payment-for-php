<?php

namespace Aftandilmmd\OderoPayment\Enums;

enum CardAssociation: string
{
    case Visa = 'VISA';
    case MasterCard = 'MASTER_CARD';
    case Amex = 'AMEX';
    case Troy = 'TROY';

    public function label(): string
    {
        return match ($this) {
            self::Visa => 'Visa',
            self::MasterCard => 'MasterCard',
            self::Amex => 'American Express',
            self::Troy => 'Troy',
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
