<?php

use Aftandilmmd\OderoPayment\DTOs\Card;
use Aftandilmmd\OderoPayment\DTOs\PaymentItem;
use Aftandilmmd\OderoPayment\DTOs\SubscriptionPlan;

// ── Card ──

it('converts card to array with all fields', function () {
    $card = new Card(
        cardHolderName: 'John Doe',
        cardNumber: '4111111111111111',
        expireYear: '2030',
        expireMonth: '12',
        cvc: '123',
        cardAlias: 'My Card',
        cardUserKey: 'user-key',
        cardToken: 'token-abc',
        storeCardAfterSuccessPayment: true,
    );

    expect($card->toArray())->toBe([
        'cardHolderName' => 'John Doe',
        'cardNumber' => '4111111111111111',
        'expireYear' => '2030',
        'expireMonth' => '12',
        'cvc' => '123',
        'cardAlias' => 'My Card',
        'cardUserKey' => 'user-key',
        'cardToken' => 'token-abc',
        'storeCardAfterSuccessPayment' => true,
    ]);
});

it('filters null values from card array', function () {
    $card = new Card(
        cardUserKey: 'user-key',
        cardToken: 'token-abc',
    );

    $array = $card->toArray();

    expect($array)->toBe([
        'cardUserKey' => 'user-key',
        'cardToken' => 'token-abc',
    ])
        ->and($array)->not->toHaveKey('cardHolderName')
        ->and($array)->not->toHaveKey('cardNumber')
        ->and($array)->not->toHaveKey('cvc');
});

it('returns empty array when all card fields are null', function () {
    $card = new Card;

    expect($card->toArray())->toBe([]);
});

it('keeps false value in card storeCardAfterSuccessPayment', function () {
    $card = new Card(storeCardAfterSuccessPayment: false);

    expect($card->toArray())->toBe([
        'storeCardAfterSuccessPayment' => false,
    ]);
});

// ── PaymentItem ──

it('converts payment item to array with all fields', function () {
    $item = new PaymentItem(
        name: 'Product A',
        price: 49.99,
        externalId: 'SKU-001',
        subMerchantId: 100,
        subMerchantPrice: 40.0,
    );

    expect($item->toArray())->toBe([
        'name' => 'Product A',
        'price' => 49.99,
        'externalId' => 'SKU-001',
        'subMerchantId' => 100,
        'subMerchantPrice' => 40.0,
    ]);
});

it('filters null optional fields from payment item', function () {
    $item = new PaymentItem(name: 'Product', price: 10.0);

    $array = $item->toArray();

    expect($array)->toBe([
        'name' => 'Product',
        'price' => 10.0,
    ])
        ->and($array)->not->toHaveKey('externalId')
        ->and($array)->not->toHaveKey('subMerchantId')
        ->and($array)->not->toHaveKey('subMerchantPrice');
});

// ── SubscriptionPlan ──

it('converts subscription plan to array', function () {
    $plan = new SubscriptionPlan(
        price: 29.99,
        periodType: 30,
        nochargeDayCount: 7,
        description: 'Monthly Plan',
    );

    expect($plan->toArray())->toBe([
        'price' => 29.99,
        'periodType' => 30,
        'nochargeDayCount' => 7,
        'description' => 'Monthly Plan',
    ]);
});

it('includes all subscription plan fields even with zero values', function () {
    $plan = new SubscriptionPlan(
        price: 0.0,
        periodType: 7,
        nochargeDayCount: 0,
        description: '',
    );

    $array = $plan->toArray();

    expect($array)->toHaveCount(4)
        ->and($array['price'])->toBe(0.0)
        ->and($array['nochargeDayCount'])->toBe(0)
        ->and($array['description'])->toBe('');
});
