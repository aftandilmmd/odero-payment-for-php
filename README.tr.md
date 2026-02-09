[English](README.md) | **Türkçe** | [Azərbaycanca](README.az.md)

# PHP için OderoPay

PHP için framework-bağımsız [OderoPay](https://developer.oderopay.com.tr/az) ödeme entegrasyonu. Azerbaycan (`odero.az`) ve Türkiye (`oderopay.com.tr`) bölgelerini sandbox ve canlı ortamlarda destekler.

PHP 8.2+ ile çalışan tüm uygulamalarda kullanılabilir -- Laravel veya başka bir framework gerektirmez.

> **Laravel mı kullanıyorsunuz?** [odero-payment-for-laravel](https://github.com/aftandilmmd/odero-payment-for-laravel) paketine bakın -- otomatik keşfetme, `config/odero.php`, `Odero` facade'ı ve Laravel Log kanal entegrasyonu ekleyen ince bir wrapper. Tüm DTO, Enum, Exception ve temel mantık bu paketten gelir.

## Gereksinimler

- PHP 8.2+
- Guzzle HTTP 7.0+

## Kurulum

```bash
composer require aftandilmmd/odero-payment-for-php
```

## Hızlı Başlangıç

```php
use Aftandilmmd\OderoPayment\OderoFactory;

$odero = OderoFactory::create([
    'api_key' => 'api-anahtarınız',
    'secret_key' => 'gizli-anahtarınız',
    'sandbox' => true,
    'region' => 'az', // 'az' veya 'tr'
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
    'items' => [['name' => 'Ürün', 'price' => 100.0]],
]);

echo $payment->paymentStatus; // "SUCCESS"
```

## Yapılandırma

```php
$odero = OderoFactory::create([
    'api_key' => 'api-anahtarınız',      // Zorunlu
    'secret_key' => 'gizli-anahtarınız', // Zorunlu
    'sandbox' => true,                    // Varsayılan: true
    'region' => 'az',                     // Varsayılan: 'az' ('az' veya 'tr')
    'auth_version' => 'V1',              // Varsayılan: 'V1'
    'timeout' => 30,                      // Varsayılan: 30 saniye
    'retry' => [
        'times' => 3,                    // Varsayılan: 3
        'sleep' => 100,                  // Varsayılan: 100ms
    ],
    'logging' => [
        'enabled' => false,              // Varsayılan: false
    ],
]);
```

### Özel Guzzle İstemcisi

Kendi Guzzle istemci örneğinizi geçebilirsiniz:

```php
use GuzzleHttp\Client;

$client = new Client(['timeout' => 60, 'proxy' => 'http://proxy:8080']);
$odero = OderoFactory::create($config, $client);
```

### PSR-3 Logger

Herhangi bir PSR-3 uyumlu logger (Monolog vb.) geçin ve loglama'yı etkinleştirin:

```php
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

$logger = new Logger('odero');
$logger->pushHandler(new StreamHandler('path/to/odero.log'));

$odero = OderoFactory::create([
    'api_key' => 'anahtarınız',
    'secret_key' => 'gizli-anahtarınız',
    'logging' => ['enabled' => true],
], logger: $logger);
```

---

## API Referansı

### Checkout Ödemeleri

Bir checkout oturumu başlatıp kullanıcıyı OderoPay'in barındırdığı ödeme sayfasına yönlendirin.

```php
$response = $odero->initCheckout([
    'price' => 100.0,
    'paidPrice' => 100.0,
    'currency' => 'AZN',
    'paymentGroup' => 'PRODUCT',
    'conversationId' => 'sipariş-123',
    'callbackUrl' => 'https://example.com/payment/callback',
    'items' => [
        ['name' => 'Aylık abonelik', 'price' => 100.0],
    ],
]);

$response->token;          // "ckm-token-abc"
$response->pageUrl;        // "https://payment.odero.az/ckm-token-abc"
$response->tokenExpireDate; // "2026-03-01T12:00:00"

// Kullanıcıyı $response->pageUrl adresine yönlendirin
```

Callback sonrası ödeme sonucunu alın:

```php
$payment = $odero->retrieveCheckout($token);

$payment->id;             // 12345
$payment->paymentStatus;  // "SUCCESS"
$payment->price;          // 100.0
$payment->cardType;       // "CREDIT_CARD"
```

---

### Kart Ödemeleri (3DS'siz)

3D Secure olmadan doğrudan kart ile ödeme alın:

```php
$payment = $odero->createPayment([
    'price' => 50.0,
    'paidPrice' => 50.0,
    'currency' => 'AZN',
    'paymentGroup' => 'PRODUCT',
    'conversationId' => 'sipariş-456',
    'card' => [
        'cardHolderName' => 'John Doe',
        'cardNumber' => '4508034508034509',
        'expireYear' => '2030',
        'expireMonth' => '12',
        'cvc' => '000',
    ],
    'items' => [
        ['name' => 'Ürün A', 'price' => 30.0],
        ['name' => 'Ürün B', 'price' => 20.0],
    ],
]);

if ($payment->paymentStatus === 'SUCCESS') {
    $payment->id;              // Ödeme ID
    $payment->binNumber;       // "450803"
    $payment->lastFourDigits;  // "4509"
    $payment->cardAssociation; // "VISA"
}
```

#### Card DTO Kullanımı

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
    new PaymentItem(name: 'Ürün A', price: 30.0),
    new PaymentItem(name: 'Ürün B', price: 20.0, externalId: 'SKU-001'),
];

$payment = $odero->createPayment([
    'price' => 50.0,
    'paidPrice' => 50.0,
    'currency' => 'AZN',
    'card' => $card->toArray(),
    'items' => array_map(fn ($item) => $item->toArray(), $items),
]);
```

#### Kaydedilmiş Kart ile Ödeme

```php
$payment = $odero->createPayment([
    'price' => 50.0,
    'paidPrice' => 50.0,
    'currency' => 'AZN',
    'card' => [
        'cardUserKey' => $savedCardUserKey,
        'cardToken' => $savedCardToken,
    ],
    'items' => [['name' => 'Ürün', 'price' => 50.0]],
]);
```

---

### 3D Secure Ödemeler

#### Adım 1: Başlat

```php
$response = $odero->init3dsPayment([
    'price' => 100.0,
    'paidPrice' => 100.0,
    'currency' => 'AZN',
    'paymentGroup' => 'PRODUCT',
    'conversationId' => 'sipariş-789',
    'callbackUrl' => 'https://example.com/payment/3ds-callback',
    'card' => [
        'cardHolderName' => 'John Doe',
        'cardNumber' => '4508034508034509',
        'expireYear' => '2030',
        'expireMonth' => '12',
        'cvc' => '000',
    ],
    'items' => [['name' => 'Ürün', 'price' => 100.0]],
]);

// 3DS formunu tarayıcıda gösterin
echo $response->decodedHtml();
```

#### Adım 2: Tamamla (callback işleyicisinde)

```php
$payment = $odero->complete3dsPayment($paymentId);

if ($payment->paymentStatus === 'SUCCESS') {
    // 3DS ödeme tamamlandı
}
```

---

### Ön Yetkilendirme

Ön yetkilendirilmiş bir ödeme oluşturun (fonları tutun) ve daha sonra tahsil edin:

```php
$payment = $odero->createPayment([
    'price' => 200.0,
    'paidPrice' => 200.0,
    'currency' => 'AZN',
    'paymentGroup' => 'PRODUCT',
    'paymentPhase' => 'PRE_AUTH',
    'card' => [...],
    'items' => [['name' => 'Otel rezervasyonu', 'price' => 200.0]],
]);

// Daha sonra fonları tahsil edin (tam veya kısmi tutar)
$captured = $odero->postAuthPayment($payment->id, 200.0);
```

---

### İadeler

#### Tam İade

```php
$refund = $odero->refund(paymentId: 12345);

$refund->id;                    // İade ID
$refund->status;                // "SUCCESS"
$refund->refundPrice;           // 100.0
$refund->refundType;            // "REFUND"
$refund->refundDestinationType; // "CARD"
```

Opsiyonel parametrelerle:

```php
$refund = $odero->refund(
    paymentId: 12345,
    conversationId: 'iade-001',
    destinationType: 'CARD',  // veya 'WALLET'
);
```

#### Kısmi İade

```php
$refund = $odero->partialRefund(
    paymentTransactionId: 99,
    refundPrice: 30.0,
    conversationId: 'kısmi-iade-001',
);

$refund->id;                   // Kısmi iade ID
$refund->refundPrice;          // 30.0
$refund->isAfterSettlement;    // false
$refund->paymentTransactionId; // 99
```

#### İade Durumunu Sorgula

```php
$refund = $odero->retrieveRefund(refundId: 5001);
$partialRefund = $odero->retrievePartialRefund(id: 7001);
```

---

### Ödeme Raporlama

#### Tek Ödeme Sorgulama

```php
$report = $odero->retrievePayment(paymentId: 12345);

$report->id;
$report->orderId;
$report->paymentStatus;
$report->paymentCard;         // Kart detayları dizisi
$report->paymentRefunds;      // İadeler dizisi
$report->paymentTransactions; // İşlemler dizisi
```

#### Ödeme Arama

```php
$results = $odero->searchPayments([
    'paymentStatus' => 'SUCCESS',
    'currency' => 'AZN',
    'minPrice' => 10.0,
    'maxPrice' => 500.0,
    'page' => 0,
    'size' => 20,
]);

$results->items;     // Ödemeler dizisi
$results->totalSize; // Toplam eşleşen ödeme sayısı
$results->size;      // Sayfa boyutu

foreach ($results->items as $payment) {
    echo "{$payment['orderId']}: {$payment['price']} AZN";
}
```

---

### Abonelikler

#### Abonelik Sorgulama

```php
$sub = $odero->retrieveSubscription(8001);

$sub->id;              // 8001
$sub->price;           // "29.99"
$sub->periodType;      // "30" (gün)
$sub->status;          // 0 (Aktif)
$sub->nextPaymentDate; // "2026-02-15"
$sub->retryCount;      // 0
```

#### Abonelik Arama

```php
$results = $odero->searchSubscriptions([
    'page' => 0,
    'size' => 10,
]);
```

#### Abonelik Durumunu Güncelle

```php
use Aftandilmmd\OderoPayment\Enums\SubscriptionStatus;

// Deaktif et
$odero->updateSubscriptionStatus(8001, SubscriptionStatus::Passive->value);

// Yeniden aktif et
$odero->updateSubscriptionStatus(8001, SubscriptionStatus::Active->value);
```

#### Abonelik Planı DTO

```php
use Aftandilmmd\OderoPayment\DTOs\SubscriptionPlan;

$plan = new SubscriptionPlan(
    price: 29.99,
    periodType: 30,       // 7 = haftalık, 30 = aylık, 360 = yıllık
    nochargeDayCount: 7,  // Ücretsiz deneme günleri
    description: 'Aylık Plan',
);

// Abonelik oluştururken $plan->toArray() kullanın
```

---

### Linkle Öde

Opsiyonel QR kodlu paylaşılabilir ödeme linkleri oluşturun.

#### Oluştur

```php
$link = $odero->createPayByLink([
    'name' => 'Premium abonelik',
    'price' => 49.99,
    'currency' => 'AZN',
    'stock' => 100,
    'enabledInstallments' => '1,2,3,6',
    'expireDate' => '2026-12-31T23:59:59',
]);

$link->id;        // 9001
$link->status;    // "ACTIVE"
$link->token;     // "pbl-token-abc"
$link->url;       // Ödeme URL'i
$link->qrCodeUrl; // QR kod resim URL'i
$link->soldCount; // 0
```

#### Güncelle

```php
$link = $odero->updatePayByLink(9001, [
    'name' => 'Güncellenmiş ürün adı',
    'price' => 59.99,
    'stock' => 50,
]);
```

#### Sorgula

```php
$link = $odero->retrievePayByLink(9001);
```

---

### Kart Saklama

#### Kaydedilmiş Kartları Ara

```php
$cards = $odero->searchStoredCards([
    'cardUserKey' => 'card-user-key-abc',
]);

foreach ($cards->items as $card) {
    echo "{$card['cardAlias']}: {$card['binNumber']}****{$card['lastFourDigits']}";
}
```

#### Kaydedilmiş Kartı Sil

```php
$odero->deleteStoredCard([
    'cardUserKey' => 'card-user-key-abc',
    'cardToken' => 'card-token-xyz',
]);
```

---

### BIN Sorgulama ve Taksitler

#### BIN Sorgulama

İlk 6 rakamdan kart ve banka bilgisi alın:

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

#### Taksit Seçenekleri

```php
// Tüm bankalar
$installments = $odero->getInstallments(100.0, 'AZN');

// Belirli banka (BIN ile)
$installments = $odero->getInstallments(100.0, 'AZN', '450803');

$installments->binNumber;         // "450803"
$installments->bankName;          // "Kapital Bank"
$installments->installmentPrices; // Taksit seçenekleri dizisi

foreach ($installments->installmentPrices as $option) {
    $count = $option['installmentNumber'];
    $total = $option['totalPrice'];
    $monthly = $option['installmentPrice'];
    echo "{$count}x {$monthly} AZN (toplam: {$total} AZN)";
}
```

---

### Alıcılar

Kaydedilmiş müşteri verileri için alıcı kayıtlarını yönetin.

#### Oluştur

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

#### Güncelle

```php
$buyer = $odero->updateBuyer(2001, [
    'name' => 'Jane',
    'email' => 'jane@example.com',
]);
```

#### Sorgula

```php
$buyer = $odero->retrieveBuyer(2001);
```

---

### Ödeme İşlemleri

Ödeme işlemlerini onaylayın veya reddedin.

#### Onayla

```php
$odero->approveTransactions([99, 100, 101]);

// İşlemsel mod: ya hep ya hiç
$odero->approveTransactions([99, 100], isTransactional: true);
```

#### Reddet

```php
$odero->disapproveTransactions([99, 100]);
```

---

## Hata Yönetimi

Tüm API hataları tipli istisna fırlatır:

```php
use Aftandilmmd\OderoPayment\Exceptions\OderoException;
use Aftandilmmd\OderoPayment\Exceptions\OderoAuthenticationException;

try {
    $payment = $odero->createPayment([...]);
} catch (OderoAuthenticationException $e) {
    // 401 - Geçersiz API kimlik bilgileri
    // $e->getMessage()  => "OderoPay authentication failed."
    // $e->getCode()     => 401
} catch (OderoException $e) {
    // 4xx/5xx - API hatası
    // $e->getMessage()  => "Invalid card number"
    // $e->getCode()     => 400
    // $e->errors        => ['errorCode' => '10051', 'errorDescription' => '...', 'errorGroup' => 'VALIDATION']
}
```

### Yanıt Yardımcı Metodları

Tüm yanıt DTO'ları `OderoResponse`'u genişletir ve içerir:

```php
$response->isSuccessful(); // Hata yoksa true
$response->hasErrors();    // Hata varsa true
$response->rawData;        // Tam ham API yanıt dizisi
$response->errors;         // Hatalar dizisi (varsa)
```

---

## Enum'lar

Paket tüm API sabitleri için tipli enum'lar sağlar:

```php
use Aftandilmmd\OderoPayment\Enums\Currency;
use Aftandilmmd\OderoPayment\Enums\PaymentStatus;
use Aftandilmmd\OderoPayment\Enums\SubscriptionStatus;

// Değerler
Currency::Azn->value;              // "AZN"
PaymentStatus::Success->value;     // "SUCCESS"
SubscriptionStatus::Active->value; // 0

// Etiketler
Currency::Azn->label();            // "Azerbaycan Manatı"
PaymentStatus::Success->label();   // "Başarılı"

// Seçim seçenekleri (değer => etiket)
Currency::options();
// ["AZN" => "Azerbaycan Manatı", "TRY" => "Türk Lirası", ...]
```

Mevcut enum'lar: `Currency`, `PaymentGroup`, `PaymentPhase`, `PaymentStatus`, `CardType`, `CardAssociation`, `RefundType`, `RefundDestinationType`, `SubscriptionStatus`, `TransactionStatus`.

---

## Test

```bash
vendor/bin/pest
```

107 test, 353 doğrulama. JSON fixture'lar ile Guzzle `MockHandler` kullanır.

## İlgili Paketler

- **[odero-payment-for-laravel](https://github.com/aftandilmmd/odero-payment-for-laravel)** -- ServiceProvider otomatik keşfetme, `Odero` facade'ı, env değişken destekli `config/odero.php` ve otomatik Laravel Log kanal entegrasyonu ekleyen Laravel wrapper. Bu paketi bağımlılık olarak gerektirir.

## Lisans

MIT
