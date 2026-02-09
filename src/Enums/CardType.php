<?php

namespace Aftandilmmd\OderoPayment\Enums;

enum CardType: string
{
    case CreditCard = 'CREDIT_CARD';
    case DebitCard = 'DEBIT_CARD';
    case PrepaidCard = 'PREPAID_CARD';

    public function label(): string
    {
        return match ($this) {
            self::CreditCard => 'Kredi Kartı',
            self::DebitCard => 'Banka Kartı',
            self::PrepaidCard => 'Ön Ödemeli Kart',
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
