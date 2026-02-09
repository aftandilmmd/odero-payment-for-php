[English](README.md) | [Türkçe](README.tr.md) | **Azərbaycanca**

# PHP üçün OderoPay

PHP üçün framework-dən asılı olmayan [OderoPay](https://developer.oderopay.com.tr/az) ödəniş inteqrasiyası. Azərbaycan (`odero.az`) və Türkiyə (`oderopay.com.tr`) regionlarını sandbox və canlı mühitlərdə dəstəkləyir.

PHP 8.2+ ilə işləyən bütün tətbiqlərdə istifadə edilə bilər -- Laravel və ya başqa bir framework tələb etmir.

> **Laravel istifadə edirsiniz?** [odero-payment-for-laravel](https://github.com/aftandilmmd/odero-payment-for-laravel) paketinə baxın -- avtomatik kəşfetmə, `config/odero.php`, `Odero` facade və Laravel Log kanal inteqrasiyası əlavə edən nazik bir wrapper. Bütün DTO, Enum, Exception və əsas məntiq bu paketdən gəlir.

## Tələblər

- PHP 8.2+
- Guzzle HTTP 7.0+

## Quraşdırma

```bash
composer require aftandilmmd/odero-payment-for-php
```

## Sürətli Başlanğıc

```php
use Aftandilmmd\OderoPayment\OderoFactory;

$odero = OderoFactory::create([
    'api_key' => 'api-açarınız',
    'secret_key' => 'gizli-açarınız',
    'sandbox' => true,
    'region' => 'az', // 'az' və ya 'tr'
]);

$payment = $odero->createPayment([
    'price' => 100.0,
    'paidPrice' => 100.0,
    'currency' => 'AZN',
    'paymentGroup' => 'PRODUCT',
    'card' => [
        'cardHolderName' => 'John Doe',
        'cardNumber' => '4508034508034509',
        'expireYear' => '2030',
        'expireMonth' => '12',
        'cvc' => '000',
    ],
    'items' => [['name' => 'Məhsul', 'price' => 100.0]],
]);

echo $payment->paymentStatus; // "SUCCESS"
```

## Konfiqurasiya

```php
$odero = OderoFactory::create([
    'api_key' => 'api-açarınız',      // Məcburi
    'secret_key' => 'gizli-açarınız', // Məcburi
    'sandbox' => true,                 // Defolt: true
    'region' => 'az',                  // Defolt: 'az' ('az' və ya 'tr')
    'auth_version' => 'V1',           // Defolt: 'V1'
    'timeout' => 30,                   // Defolt: 30 saniyə
    'retry' => [
        'times' => 3,                 // Defolt: 3
        'sleep' => 100,               // Defolt: 100ms
    ],
    'logging' => [
        'enabled' => false,           // Defolt: false
    ],
]);
```

### Xüsusi Guzzle Klienti

Öz Guzzle klient nümunənizi ötürə bilərsiniz:

```php
use GuzzleHttp\Client;

$client = new Client(['timeout' => 60, 'proxy' => 'http://proxy:8080']);
$odero = OderoFactory::create($config, $client);
```

### PSR-3 Logger

İstənilən PSR-3 uyğun logger (Monolog və s.) ötürün və log yazmağı aktivləşdirin:

```php
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

$logger = new Logger('odero');
$logger->pushHandler(new StreamHandler('path/to/odero.log'));

$odero = OderoFactory::create([
    'api_key' => 'açarınız',
    'secret_key' => 'gizli-açarınız',
    'logging' => ['enabled' => true],
], logger: $logger);
```

---

## API Arayışı

### Checkout Ödənişləri

Checkout sessiyası başladın və istifadəçini OderoPay-in barındırdığı ödəniş səhifəsinə yönləndirin.

```php
$response = $odero->initCheckout([
    'price' => 100.0,
    'paidPrice' => 100.0,
    'currency' => 'AZN',
    'paymentGroup' => 'PRODUCT',
    'conversationId' => 'sifariş-123',
    'callbackUrl' => 'https://example.com/payment/callback',
    'items' => [
        ['name' => 'Aylıq abunəlik', 'price' => 100.0],
    ],
]);

$response->token;          // "ckm-token-abc"
$response->pageUrl;        // "https://payment.odero.az/ckm-token-abc"
$response->tokenExpireDate; // "2026-03-01T12:00:00"

// İstifadəçini $response->pageUrl ünvanına yönləndirin
```

Callback sonrası ödəniş nəticəsini alın:

```php
$payment = $odero->retrieveCheckout($token);

$payment->id;             // 12345
$payment->paymentStatus;  // "SUCCESS"
$payment->price;          // 100.0
$payment->cardType;       // "CREDIT_CARD"
```

---

### Kart Ödənişləri (3DS-siz)

3D Secure olmadan birbaşa kartla ödəniş alın:

```php
$payment = $odero->createPayment([
    'price' => 50.0,
    'paidPrice' => 50.0,
    'currency' => 'AZN',
    'paymentGroup' => 'PRODUCT',
    'conversationId' => 'sifariş-456',
    'card' => [
        'cardHolderName' => 'John Doe',
        'cardNumber' => '4508034508034509',
        'expireYear' => '2030',
        'expireMonth' => '12',
        'cvc' => '000',
    ],
    'items' => [
        ['name' => 'Məhsul A', 'price' => 30.0],
        ['name' => 'Məhsul B', 'price' => 20.0],
    ],
]);

if ($payment->paymentStatus === 'SUCCESS') {
    $payment->id;              // Ödəniş ID
    $payment->binNumber;       // "450803"
    $payment->lastFourDigits;  // "4509"
    $payment->cardAssociation; // "VISA"
}
```

#### Card DTO İstifadəsi

```php
use Aftandilmmd\OderoPayment\DTOs\Card;
use Aftandilmmd\OderoPayment\DTOs\PaymentItem;

$card = new Card(
    cardHolderName: 'John Doe',
    cardNumber: '4508034508034509',
    expireYear: '2030',
    expireMonth: '12',
    cvc: '000',
    storeCardAfterSuccessPayment: true,
    cardAlias: 'Visa Kartım',
);

$items = [
    new PaymentItem(name: 'Məhsul A', price: 30.0),
    new PaymentItem(name: 'Məhsul B', price: 20.0, externalId: 'SKU-001'),
];

$payment = $odero->createPayment([
    'price' => 50.0,
    'paidPrice' => 50.0,
    'currency' => 'AZN',
    'card' => $card->toArray(),
    'items' => array_map(fn ($item) => $item->toArray(), $items),
]);
```

#### Saxlanmış Kartla Ödəniş

```php
$payment = $odero->createPayment([
    'price' => 50.0,
    'paidPrice' => 50.0,
    'currency' => 'AZN',
    'card' => [
        'cardUserKey' => $savedCardUserKey,
        'cardToken' => $savedCardToken,
    ],
    'items' => [['name' => 'Məhsul', 'price' => 50.0]],
]);
```

---

### 3D Secure Ödənişlər

#### Addım 1: Başlat

```php
$response = $odero->init3dsPayment([
    'price' => 100.0,
    'paidPrice' => 100.0,
    'currency' => 'AZN',
    'paymentGroup' => 'PRODUCT',
    'conversationId' => 'sifariş-789',
    'callbackUrl' => 'https://example.com/payment/3ds-callback',
    'card' => [
        'cardHolderName' => 'John Doe',
        'cardNumber' => '4508034508034509',
        'expireYear' => '2030',
        'expireMonth' => '12',
        'cvc' => '000',
    ],
    'items' => [['name' => 'Məhsul', 'price' => 100.0]],
]);

// 3DS formanı brauzerdə göstərin
echo $response->decodedHtml();
```

#### Addım 2: Tamamla (callback işləyicisində)

```php
$payment = $odero->complete3dsPayment($paymentId);

if ($payment->paymentStatus === 'SUCCESS') {
    // 3DS ödəniş tamamlandı
}
```

---

### Ön İcazələndirmə

Ön icazələndirilmiş ödəniş yaradın (vəsaitləri saxlayın) və sonra tahsil edin:

```php
$payment = $odero->createPayment([
    'price' => 200.0,
    'paidPrice' => 200.0,
    'currency' => 'AZN',
    'paymentGroup' => 'PRODUCT',
    'paymentPhase' => 'PRE_AUTH',
    'card' => [...],
    'items' => [['name' => 'Otel rezervasiyası', 'price' => 200.0]],
]);

// Sonra vəsaitləri tahsil edin (tam və ya qismən məbləğ)
$captured = $odero->postAuthPayment($payment->id, 200.0);
```

---

### Geri Ödəmələr

#### Tam Geri Ödəmə

```php
$refund = $odero->refund(paymentId: 12345);

$refund->id;                    // Geri ödəmə ID
$refund->status;                // "SUCCESS"
$refund->refundPrice;           // 100.0
$refund->refundType;            // "REFUND"
$refund->refundDestinationType; // "CARD"
```

Opsional parametrlərlə:

```php
$refund = $odero->refund(
    paymentId: 12345,
    conversationId: 'geri-odeme-001',
    destinationType: 'CARD',  // və ya 'WALLET'
);
```

#### Qismən Geri Ödəmə

```php
$refund = $odero->partialRefund(
    paymentTransactionId: 99,
    refundPrice: 30.0,
    conversationId: 'qismen-geri-odeme-001',
);

$refund->id;                   // Qismən geri ödəmə ID
$refund->refundPrice;          // 30.0
$refund->isAfterSettlement;    // false
$refund->paymentTransactionId; // 99
```

#### Geri Ödəmə Statusunu Sorğula

```php
$refund = $odero->retrieveRefund(refundId: 5001);
$partialRefund = $odero->retrievePartialRefund(id: 7001);
```

---

### Ödəniş Hesabatı

#### Tək Ödəniş Sorğusu

```php
$report = $odero->retrievePayment(paymentId: 12345);

$report->id;
$report->orderId;
$report->paymentStatus;
$report->paymentCard;         // Kart detalları massivi
$report->paymentRefunds;      // Geri ödəmələr massivi
$report->paymentTransactions; // Əməliyyatlar massivi
```

#### Ödəniş Axtarışı

```php
$results = $odero->searchPayments([
    'paymentStatus' => 'SUCCESS',
    'currency' => 'AZN',
    'minPrice' => 10.0,
    'maxPrice' => 500.0,
    'page' => 0,
    'size' => 20,
]);

$results->items;     // Ödənişlər massivi
$results->totalSize; // Ümumi uyğun gələn ödəniş sayı
$results->size;      // Səhifə ölçüsü

foreach ($results->items as $payment) {
    echo "{$payment['orderId']}: {$payment['price']} AZN";
}
```

---

### Abunəliklər

#### Abunəlik Sorğusu

```php
$sub = $odero->retrieveSubscription(8001);

$sub->id;              // 8001
$sub->price;           // "29.99"
$sub->periodType;      // "30" (gün)
$sub->status;          // 0 (Aktiv)
$sub->nextPaymentDate; // "2026-02-15"
$sub->retryCount;      // 0
```

#### Abunəlik Axtarışı

```php
$results = $odero->searchSubscriptions([
    'page' => 0,
    'size' => 10,
]);
```

#### Abunəlik Statusunu Yenilə

```php
use Aftandilmmd\OderoPayment\Enums\SubscriptionStatus;

// Deaktiv et
$odero->updateSubscriptionStatus(8001, SubscriptionStatus::Passive->value);

// Yenidən aktiv et
$odero->updateSubscriptionStatus(8001, SubscriptionStatus::Active->value);
```

#### Abunəlik Planı DTO

```php
use Aftandilmmd\OderoPayment\DTOs\SubscriptionPlan;

$plan = new SubscriptionPlan(
    price: 29.99,
    periodType: 30,       // 7 = həftəlik, 30 = aylıq, 360 = illik
    nochargeDayCount: 7,  // Pulsuz sınaq günləri
    description: 'Aylıq Plan',
);

// Abunəlik yaradarkən $plan->toArray() istifadə edin
```

---

### Linklə Ödə

Opsional QR kodlu paylaşıla bilən ödəniş linkləri yaradın.

#### Yarat

```php
$link = $odero->createPayByLink([
    'name' => 'Premium abunəlik',
    'price' => 49.99,
    'currency' => 'AZN',
    'stock' => 100,
    'enabledInstallments' => '1,2,3,6',
    'expireDate' => '2026-12-31T23:59:59',
]);

$link->id;        // 9001
$link->status;    // "ACTIVE"
$link->token;     // "pbl-token-abc"
$link->url;       // Ödəniş URL-i
$link->qrCodeUrl; // QR kod şəkil URL-i
$link->soldCount; // 0
```

#### Yenilə

```php
$link = $odero->updatePayByLink(9001, [
    'name' => 'Yenilənmiş məhsul adı',
    'price' => 59.99,
    'stock' => 50,
]);
```

#### Sorğula

```php
$link = $odero->retrievePayByLink(9001);
```

---

### Kart Saxlama

#### Saxlanmış Kartları Axtar

```php
$cards = $odero->searchStoredCards([
    'cardUserKey' => 'card-user-key-abc',
]);

foreach ($cards->items as $card) {
    echo "{$card['cardAlias']}: {$card['binNumber']}****{$card['lastFourDigits']}";
}
```

#### Saxlanmış Kartı Sil

```php
$odero->deleteStoredCard([
    'cardUserKey' => 'card-user-key-abc',
    'cardToken' => 'card-token-xyz',
]);
```

---

### BIN Sorğulama və Taksitlər

#### BIN Sorğulama

İlk 6 rəqəmdən kart və bank məlumatı alın:

```php
$bin = $odero->lookupBin('450803');

$bin->binNumber;       // "450803"
$bin->cardType;        // "CREDIT_CARD"
$bin->cardAssociation; // "VISA"
$bin->cardBrand;       // "Bonus"
$bin->bankName;        // "Kapital Bank"
$bin->bankCode;        // 101
$bin->commercial;      // false
```

#### Taksit Seçimləri

```php
// Bütün banklar
$installments = $odero->getInstallments(100.0, 'AZN');

// Müəyyən bank (BIN ilə)
$installments = $odero->getInstallments(100.0, 'AZN', '450803');

$installments->binNumber;         // "450803"
$installments->bankName;          // "Kapital Bank"
$installments->installmentPrices; // Taksit seçimləri massivi

foreach ($installments->installmentPrices as $option) {
    $count = $option['installmentNumber'];
    $total = $option['totalPrice'];
    $monthly = $option['installmentPrice'];
    echo "{$count}x {$monthly} AZN (cəmi: {$total} AZN)";
}
```

---

### Alıcılar

Saxlanmış müştəri məlumatları üçün alıcı qeydlərini idarə edin.

#### Yarat

```php
$buyer = $odero->createBuyer([
    'name' => 'John',
    'surname' => 'Doe',
    'email' => 'john@example.com',
    'gsmNumber' => '+994501234567',
    'identityNumber' => 'ABC123',
    'registrationAddress' => 'Bakı, Azərbaycan',
    'city' => 'Bakı',
    'country' => 'Azərbaycan',
]);

$buyer->id;     // 2001
$buyer->status; // "ACTIVE"
```

#### Yenilə

```php
$buyer = $odero->updateBuyer(2001, [
    'name' => 'Jane',
    'email' => 'jane@example.com',
]);
```

#### Sorğula

```php
$buyer = $odero->retrieveBuyer(2001);
```

---

### Ödəniş Əməliyyatları

Ödəniş əməliyyatlarını təsdiqləyin və ya rədd edin.

#### Təsdiq Et

```php
$odero->approveTransactions([99, 100, 101]);

// Əməliyyat rejimi: ya hamısı ya heç biri
$odero->approveTransactions([99, 100], isTransactional: true);
```

#### Rədd Et

```php
$odero->disapproveTransactions([99, 100]);
```

---

## Xəta İdarəetməsi

Bütün API xətaları tipli istisna atır:

```php
use Aftandilmmd\OderoPayment\Exceptions\OderoException;
use Aftandilmmd\OderoPayment\Exceptions\OderoAuthenticationException;

try {
    $payment = $odero->createPayment([...]);
} catch (OderoAuthenticationException $e) {
    // 401 - Yanlış API kimlik məlumatları
    // $e->getMessage()  => "OderoPay authentication failed."
    // $e->getCode()     => 401
} catch (OderoException $e) {
    // 4xx/5xx - API xətası
    // $e->getMessage()  => "Invalid card number"
    // $e->getCode()     => 400
    // $e->errors        => ['errorCode' => '10051', 'errorDescription' => '...', 'errorGroup' => 'VALIDATION']
}
```

### Cavab Köməkçi Metodları

Bütün cavab DTO-ları `OderoResponse`-u genişləndirir və daxildir:

```php
$response->isSuccessful(); // Xəta yoxdursa true
$response->hasErrors();    // Xəta varsa true
$response->rawData;        // Tam xam API cavab massivi
$response->errors;         // Xətalar massivi (varsa)
```

---

## Enum-lar

Paket bütün API sabitləri üçün tipli enum-lar təmin edir:

```php
use Aftandilmmd\OderoPayment\Enums\Currency;
use Aftandilmmd\OderoPayment\Enums\PaymentStatus;
use Aftandilmmd\OderoPayment\Enums\SubscriptionStatus;

// Dəyərlər
Currency::Azn->value;              // "AZN"
PaymentStatus::Success->value;     // "SUCCESS"
SubscriptionStatus::Active->value; // 0

// Etiketlər
Currency::Azn->label();            // "Azərbaycan Manatı"
PaymentStatus::Success->label();   // "Uğurlu"

// Seçim variantları (dəyər => etiket)
Currency::options();
// ["AZN" => "Azərbaycan Manatı", "TRY" => "Türk Lirəsi", ...]
```

Mövcud enum-lar: `Currency`, `PaymentGroup`, `PaymentPhase`, `PaymentStatus`, `CardType`, `CardAssociation`, `RefundType`, `RefundDestinationType`, `SubscriptionStatus`, `TransactionStatus`.

---

## Test

```bash
vendor/bin/pest
```

107 test, 353 doğrulama. JSON fixture-lar ilə Guzzle `MockHandler` istifadə edir.

## Əlaqəli Paketlər

- **[odero-payment-for-laravel](https://github.com/aftandilmmd/odero-payment-for-laravel)** -- ServiceProvider avtomatik kəşfetmə, `Odero` facade, env dəyişən dəstəkli `config/odero.php` və avtomatik Laravel Log kanal inteqrasiyası əlavə edən Laravel wrapper. Bu paketi asılılıq olaraq tələb edir.

## Lisenziya

MIT
