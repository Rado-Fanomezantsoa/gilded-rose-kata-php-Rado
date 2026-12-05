<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    /**
     * @dataProvider characterizationCases
     */
    public function testUpdateQuality(
        string $name,
        int $sellIn,
        int $quality,
        int $expectedSellIn,
        int $expectedQuality
    ): void {
        $item = new Item($name, $sellIn, $quality);

        (new GildedRose([$item]))->updateQuality();

        $this->assertSame($expectedSellIn, $item->sellIn);
        $this->assertSame($expectedQuality, $item->quality);
    }

    public function testRejectsNullInventory(): void
    {
        $this->expectException(\NullPointerException::class);
        new GildedRose(null);
    }

    public function testRejectsNullItem(): void
    {
        $this->expectException(\NullPointerException::class);
        new GildedRose([null]);
    }

    public function testRejectsUnnamedItem(): void
    {
        $this->expectException(\NullPointerException::class);
        new GildedRose([new Item('', 10, 20)]);
    }

    public function characterizationCases(): array
    {
        return [
            'normal item before sell date' => ['Normal item', 10, 20, 9, 19],
            'normal item on sell date' => ['Normal item', 0, 20, -1, 18],
            'normal item after sell date' => ['Normal item', -1, 20, -2, 18],
            'normal item at zero quality' => ['Normal item', 5, 0, 4, 0],

            'Aged Brie before sell date' => ['Aged Brie', 10, 20, 9, 21],
            'Aged Brie on sell date' => ['Aged Brie', 0, 20, -1, 22],
            'Aged Brie after sell date' => ['Aged Brie', -1, 20, -2, 22],
            'Aged Brie at maximum quality' => ['Aged Brie', 5, 50, 4, 50],

            'Sulfuras before sell date' => ['Sulfuras, Hand of Ragnaros', 10, 80, 10, 80],
            'Sulfuras after sell date' => ['Sulfuras, Hand of Ragnaros', -1, 80, -1, 80],

            'Backstage passes more than ten days out' => ['Backstage passes to a TAFKAL80ETC concert', 11, 20, 10, 21],
            'Backstage passes ten days out' => ['Backstage passes to a TAFKAL80ETC concert', 10, 20, 9, 22],
            'Backstage passes six days out' => ['Backstage passes to a TAFKAL80ETC concert', 6, 20, 5, 22],
            'Backstage passes five days out' => ['Backstage passes to a TAFKAL80ETC concert', 5, 20, 4, 23],
            'Backstage passes on sell date' => ['Backstage passes to a TAFKAL80ETC concert', 0, 20, -1, 0],
            'Backstage passes after sell date' => ['Backstage passes to a TAFKAL80ETC concert', -1, 20, -2, 0],
            'Backstage passes at maximum quality' => ['Backstage passes to a TAFKAL80ETC concert', 10, 50, 9, 50],

            'Conjured item before sell date' => ['Conjured Mana Cake', 10, 20, 9, 18],
            'Conjured item on sell date' => ['Conjured Mana Cake', 0, 20, -1, 16],
            'Conjured item after sell date' => ['Conjured Mana Cake', -1, 20, -2, 16],
            'Conjured item at zero quality' => ['Conjured Mana Cake', 5, 1, 4, 0],
        ];
    }
}
