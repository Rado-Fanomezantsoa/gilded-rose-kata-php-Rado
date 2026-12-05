<?php

declare(strict_types=1);

namespace GildedRose;

final class NormalItemUpdater extends BaseItemUpdater
{
    protected function updateDailyQuality(Item $item): void
    {
        $this->decreaseQuality($item);
    }

    protected function updateExpiredQuality(Item $item): void
    {
        if ($this->isExpired($item)) {
            $this->decreaseQuality($item);
        }
    }
}
