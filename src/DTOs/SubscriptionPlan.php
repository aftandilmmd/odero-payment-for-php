<?php

namespace Aftandilmmd\OderoPayment\DTOs;

readonly class SubscriptionPlan
{
    public function __construct(
        public float $price,
        public int $periodType,
        public int $nochargeDayCount,
        public string $description,
    ) {}

    public function toArray(): array
    {
        return [
            'price' => $this->price,
            'periodType' => $this->periodType,
            'nochargeDayCount' => $this->nochargeDayCount,
            'description' => $this->description,
        ];
    }
}
