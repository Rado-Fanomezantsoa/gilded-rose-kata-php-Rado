<?php

declare(strict_types=1);

namespace GildedRose;

final class ConjuredItemUpdater extends BaseItemUpdater
{
    protected function updateDailyQuality(Item $item): void
    {
        $this->decreaseQualityBy($item, 2);
    }

    protected function updateExpiredQuality(Item $item): void
    {
        if ($this->isExpired($item)) {
            $this->decreaseQualityBy($item, 2);
        }
    }

    private function decreaseQualityBy(Item $item, int $amount): void
    {
        $item->quality = max(self::MIN_QUALITY, $item->quality - $amount);
    }
}
