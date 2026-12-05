<?php

declare(strict_types=1);

namespace GildedRose;

final class DegradingItemUpdater extends BaseItemUpdater
{
    public function __construct(
        private int $dailyRate
    ) {
    }

    protected function updateDailyQuality(Item $item): void
    {
        $this->decreaseQualityBy($item, $this->dailyRate);
    }

    protected function updateExpiredQuality(Item $item): void
    {
        if ($this->isExpired($item)) {
            $this->decreaseQualityBy($item, $this->dailyRate);
        }
    }

    private function decreaseQualityBy(Item $item, int $amount): void
    {
        $item->quality = max(self::MIN_QUALITY, $item->quality - $amount);
    }
}
