<?php

use Aftandilmmd\OderoPayment\Enums\CardAssociation;
use Aftandilmmd\OderoPayment\Enums\CardType;
use Aftandilmmd\OderoPayment\Enums\Currency;
use Aftandilmmd\OderoPayment\Enums\PaymentGroup;
use Aftandilmmd\OderoPayment\Enums\PaymentPhase;
use Aftandilmmd\OderoPayment\Enums\PaymentStatus;
use Aftandilmmd\OderoPayment\Enums\RefundDestinationType;
use Aftandilmmd\OderoPayment\Enums\RefundType;
use Aftandilmmd\OderoPayment\Enums\SubscriptionStatus;
use Aftandilmmd\OderoPayment\Enums\TransactionStatus;

// ── Currency ──

it('has correct currency values', function () {
    expect(Currency::Azn->value)->toBe('AZN')
        ->and(Currency::Try->value)->toBe('TRY')
        ->and(Currency::Eur->value)->toBe('EUR')
        ->and(Currency::Usd->value)->toBe('USD');
});

it('returns currency labels', function () {
    expect(Currency::Azn->label())->toBe('Azerbaycan Manatı')
        ->and(Currency::Usd->label())->toBe('ABD Doları');
});

it('returns currency options as value => label map', function () {
    $options = Currency::options();

    expect($options)->toBeArray()
        ->toHaveCount(4)
        ->and($options['AZN'])->toBe('Azerbaycan Manatı')
        ->and($options['TRY'])->toBe('Türk Lirası')
        ->and($options['EUR'])->toBe('Euro')
        ->and($options['USD'])->toBe('ABD Doları');
});

// ── PaymentGroup ──

it('has correct payment group values', function () {
    expect(PaymentGroup::Product->value)->toBe('PRODUCT')
        ->and(PaymentGroup::ListingOrSubscription->value)->toBe('LISTING_OR_SUBSCRIPTION')
        ->and(PaymentGroup::Subscription->value)->toBe('SUBSCRIPTION');
});

it('returns payment group options', function () {
    $options = PaymentGroup::options();

    expect($options)->toHaveCount(3)
        ->and($options['PRODUCT'])->toBe('Ürün');
});

// ── PaymentPhase ──

it('has correct payment phase values', function () {
    expect(PaymentPhase::Auth->value)->toBe('AUTH')
        ->and(PaymentPhase::PreAuth->value)->toBe('PRE_AUTH');
});

it('returns payment phase options', function () {
    $options = PaymentPhase::options();

    expect($options)->toHaveCount(2)
        ->and($options['PRE_AUTH'])->toBe('Ön Otorizasyon');
});

// ── PaymentStatus ──

it('has correct payment status values', function () {
    expect(PaymentStatus::Success->value)->toBe('SUCCESS')
        ->and(PaymentStatus::Failure->value)->toBe('FAILURE')
        ->and(PaymentStatus::InitThreeDs->value)->toBe('INIT_THREEDS')
        ->and(PaymentStatus::CallbackThreeDs->value)->toBe('CALLBACK_THREEDS')
        ->and(PaymentStatus::WaitingForApproval->value)->toBe('WAITING_FOR_APPROVAL');
});

it('returns payment status options', function () {
    $options = PaymentStatus::options();

    expect($options)->toHaveCount(5)
        ->and($options['SUCCESS'])->toBe('Başarılı');
});

// ── CardType ──

it('has correct card type values', function () {
    expect(CardType::CreditCard->value)->toBe('CREDIT_CARD')
        ->and(CardType::DebitCard->value)->toBe('DEBIT_CARD')
        ->and(CardType::PrepaidCard->value)->toBe('PREPAID_CARD');
});

it('returns card type options', function () {
    $options = CardType::options();

    expect($options)->toHaveCount(3)
        ->and($options['CREDIT_CARD'])->toBe('Kredi Kartı');
});

// ── CardAssociation ──

it('has correct card association values', function () {
    expect(CardAssociation::Visa->value)->toBe('VISA')
        ->and(CardAssociation::MasterCard->value)->toBe('MASTER_CARD')
        ->and(CardAssociation::Amex->value)->toBe('AMEX')
        ->and(CardAssociation::Troy->value)->toBe('TROY');
});

it('returns card association options', function () {
    $options = CardAssociation::options();

    expect($options)->toHaveCount(4)
        ->and($options['VISA'])->toBe('Visa')
        ->and($options['MASTER_CARD'])->toBe('MasterCard');
});

// ── RefundType ──

it('has correct refund type values', function () {
    expect(RefundType::Cancel->value)->toBe('CANCEL')
        ->and(RefundType::Refund->value)->toBe('REFUND');
});

it('returns refund type options', function () {
    $options = RefundType::options();

    expect($options)->toHaveCount(2)
        ->and($options['REFUND'])->toBe('İade');
});

// ── RefundDestinationType ──

it('has correct refund destination type values', function () {
    expect(RefundDestinationType::Card->value)->toBe('CARD')
        ->and(RefundDestinationType::Wallet->value)->toBe('WALLET');
});

it('returns refund destination type options', function () {
    $options = RefundDestinationType::options();

    expect($options)->toHaveCount(2)
        ->and($options['CARD'])->toBe('Kart');
});

// ── SubscriptionStatus ──

it('has correct subscription status values', function () {
    expect(SubscriptionStatus::Active->value)->toBe(0)
        ->and(SubscriptionStatus::Passive->value)->toBe(1)
        ->and(SubscriptionStatus::Pending->value)->toBe(2)
        ->and(SubscriptionStatus::Deleted->value)->toBe(3)
        ->and(SubscriptionStatus::Processing->value)->toBe(4)
        ->and(SubscriptionStatus::Anomaly->value)->toBe(5)
        ->and(SubscriptionStatus::Waiting->value)->toBe(6);
});

it('returns subscription status options', function () {
    $options = SubscriptionStatus::options();

    expect($options)->toHaveCount(7)
        ->and($options[0])->toBe('Aktif')
        ->and($options[1])->toBe('Pasif');
});

// ── TransactionStatus ──

it('has correct transaction status values', function () {
    expect(TransactionStatus::WaitingForApproval->value)->toBe('WAITING_FOR_APPROVE')
        ->and(TransactionStatus::Approved->value)->toBe('APPROVED')
        ->and(TransactionStatus::PayoutStarted->value)->toBe('PAYOUT_STARTED')
        ->and(TransactionStatus::PayoutCompleted->value)->toBe('PAYOUT_COMPLETED');
});

it('returns transaction status options', function () {
    $options = TransactionStatus::options();

    expect($options)->toHaveCount(4)
        ->and($options['APPROVED'])->toBe('Onaylandı');
});

// ── Can construct enums from values ──

it('constructs enums from backed values', function () {
    expect(Currency::from('AZN'))->toBe(Currency::Azn)
        ->and(PaymentStatus::from('SUCCESS'))->toBe(PaymentStatus::Success)
        ->and(SubscriptionStatus::from(0))->toBe(SubscriptionStatus::Active)
        ->and(CardType::from('CREDIT_CARD'))->toBe(CardType::CreditCard);
});

it('returns null for invalid enum values with tryFrom', function () {
    expect(Currency::tryFrom('INVALID'))->toBeNull()
        ->and(PaymentStatus::tryFrom('UNKNOWN'))->toBeNull()
        ->and(SubscriptionStatus::tryFrom(99))->toBeNull();
});
