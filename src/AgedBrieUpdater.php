<?php

declare(strict_types=1);

namespace GildedRose;

final class AgedBrieUpdater extends BaseItemUpdater
{
    protected function updateDailyQuality(Item $item): void
    {
        $this->increaseQuality($item);
    }

    protected function updateExpiredQuality(Item $item): void
    {
        if ($this->isExpired($item)) {
            $this->increaseQuality($item);
        }
    }
}
