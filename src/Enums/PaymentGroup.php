<?php

namespace Aftandilmmd\OderoPayment\Enums;

enum PaymentGroup: string
{
    case Product = 'PRODUCT';
    case ListingOrSubscription = 'LISTING_OR_SUBSCRIPTION';
    case Subscription = 'SUBSCRIPTION';

    public function label(): string
    {
        return match ($this) {
            self::Product => 'Ürün',
            self::ListingOrSubscription => 'İlan veya Abonelik',
            self::Subscription => 'Abonelik',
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
