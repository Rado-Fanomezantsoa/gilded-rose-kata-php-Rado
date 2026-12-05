<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';
    private const BACKSTAGE_PASS = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const MIN_QUALITY = 0;
    private const MAX_QUALITY = 50;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updateItem($item);
        }
    }

    private function updateItem(Item $item): void
    {
        if ($this->isSulfuras($item)) {
            return;
        }

        $this->updateDailyQuality($item);
        $this->decreaseSellIn($item);
        $this->updateExpiredQuality($item);
    }

    private function updateDailyQuality(Item $item): void
    {
        switch ($item->name) {
            case self::AGED_BRIE:
                $this->increaseQuality($item);
                break;

            case self::BACKSTAGE_PASS:
                $this->increaseQuality($item);

                if ($item->sellIn < 11) {
                    $this->increaseQuality($item);
                }

                if ($item->sellIn < 6) {
                    $this->increaseQuality($item);
                }
                break;

            default:
                $this->decreaseQuality($item);
                break;
        }
    }

    private function decreaseSellIn(Item $item): void
    {
        $item->sellIn--;
    }

    private function updateExpiredQuality(Item $item): void
    {
        if (!$this->isExpired($item)) {
            return;
        }

        switch ($item->name) {
            case self::AGED_BRIE:
                $this->increaseQuality($item);
                break;

            case self::BACKSTAGE_PASS:
                $item->quality = self::MIN_QUALITY;
                break;

            default:
                $this->decreaseQuality($item);
                break;
        }
    }

    private function isAgedBrie(Item $item): bool
    {
        return $item->name === self::AGED_BRIE;
    }

    private function isBackstagePass(Item $item): bool
    {
        return $item->name === self::BACKSTAGE_PASS;
    }

    private function isSulfuras(Item $item): bool
    {
        return $item->name === self::SULFURAS;
    }

    private function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality++;
        }
    }

    private function decreaseQuality(Item $item): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality--;
        }
    }

    private function isExpired(Item $item): bool
    {
        return $item->sellIn < 0;
    }
}
