<?php

declare(strict_types=1);

namespace GildedRose;

abstract class BaseItemUpdater implements ItemUpdater
{
    protected const MIN_QUALITY = 0;
    protected const MAX_QUALITY = 50;

    public function update(Item $item): void
    {
        $this->updateDailyQuality($item);
        $this->decreaseSellIn($item);
        $this->updateExpiredQuality($item);
    }

    abstract protected function updateDailyQuality(Item $item): void;

    abstract protected function updateExpiredQuality(Item $item): void;

    protected function decreaseSellIn(Item $item): void
    {
        $item->sellIn--;
    }

    protected function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality++;
        }
    }

    protected function decreaseQuality(Item $item): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality--;
        }
    }

    protected function isExpired(Item $item): bool
    {
        return $item->sellIn < 0;
    }
}
