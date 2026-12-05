<?php

declare(strict_types=1);

namespace GildedRose;

final class BackstagePassesUpdater extends BaseItemUpdater
{
    protected function updateDailyQuality(Item $item): void
    {
        $this->increaseQuality($item);

        if ($item->sellIn < 11) {
            $this->increaseQuality($item);
        }

        if ($item->sellIn < 6) {
            $this->increaseQuality($item);
        }
    }

    protected function updateExpiredQuality(Item $item): void
    {
        if ($this->isExpired($item)) {
            $item->quality = self::MIN_QUALITY;
        }
    }
}
