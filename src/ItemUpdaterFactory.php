<?php

declare(strict_types=1);

namespace GildedRose;

final class ItemUpdaterFactory
{
    private const AGED_BRIE = 'Aged Brie';
    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const CONJURED = 'Conjured';

    public function forItem(Item $item): ItemUpdater
    {
        if (str_starts_with($item->name, self::CONJURED)) {
            return new DegradingItemUpdater(2);
        }

        return match ($item->name) {
            self::AGED_BRIE => new AgedBrieUpdater(),
            self::BACKSTAGE_PASSES => new BackstagePassesUpdater(),
            self::SULFURAS => new SulfurasUpdater(),
            default => new DegradingItemUpdater(1),
        };
    }
}
