<?php

namespace Aftandilmmd\OderoPayment\Enums;

enum TransactionStatus: string
{
    case WaitingForApproval = 'WAITING_FOR_APPROVE';
    case Approved = 'APPROVED';
    case PayoutStarted = 'PAYOUT_STARTED';
    case PayoutCompleted = 'PAYOUT_COMPLETED';

    public function label(): string
    {
        return match ($this) {
            self::WaitingForApproval => 'Onay Bekleniyor',
            self::Approved => 'Onaylandı',
            self::PayoutStarted => 'Ödeme Başladı',
            self::PayoutCompleted => 'Ödeme Tamamlandı',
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
