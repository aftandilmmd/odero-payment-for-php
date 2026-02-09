<?php

namespace Aftandilmmd\OderoPayment\Enums;

enum RefundType: string
{
    case Cancel = 'CANCEL';
    case Refund = 'REFUND';

    public function label(): string
    {
        return match ($this) {
            self::Cancel => 'İptal',
            self::Refund => 'İade',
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
