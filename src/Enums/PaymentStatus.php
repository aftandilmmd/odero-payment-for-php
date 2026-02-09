<?php

namespace Aftandilmmd\OderoPayment\Enums;

enum PaymentStatus: string
{
    case Success = 'SUCCESS';
    case Failure = 'FAILURE';
    case InitThreeDs = 'INIT_THREEDS';
    case CallbackThreeDs = 'CALLBACK_THREEDS';
    case WaitingForApproval = 'WAITING_FOR_APPROVAL';

    public function label(): string
    {
        return match ($this) {
            self::Success => 'Başarılı',
            self::Failure => 'Başarısız',
            self::InitThreeDs => '3DS Başlatıldı',
            self::CallbackThreeDs => '3DS Geri Dönüş',
            self::WaitingForApproval => 'Onay Bekleniyor',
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
