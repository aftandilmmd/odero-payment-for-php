<?php

namespace Aftandilmmd\OderoPayment\Enums;

enum PaymentPhase: string
{
    case Auth = 'AUTH';
    case PreAuth = 'PRE_AUTH';

    public function label(): string
    {
        return match ($this) {
            self::Auth => 'Otorizasyon',
            self::PreAuth => 'Ön Otorizasyon',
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
