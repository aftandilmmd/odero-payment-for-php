<?php

namespace Aftandilmmd\OderoPayment\Enums;

enum SubscriptionStatus: int
{
    case Active = 0;
    case Passive = 1;
    case Pending = 2;
    case Deleted = 3;
    case Processing = 4;
    case Anomaly = 5;
    case Waiting = 6;

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Aktif',
            self::Passive => 'Pasif',
            self::Pending => 'Beklemede',
            self::Deleted => 'Silinmiş',
            self::Processing => 'İşleniyor',
            self::Anomaly => 'Anomali',
            self::Waiting => 'Sırada',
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
