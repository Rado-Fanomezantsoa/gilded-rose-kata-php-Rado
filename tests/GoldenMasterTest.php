<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GoldenMasterTest extends TestCase
{
    private const GOLDEN_MASTER_SHA256 = 'fe7df4b900adcd4e0d983406d0ae7028b077c018ba4433a1438f6785844204fa';

    public function testGoldenMasterOverThreeDays(): void
    {
        $reference = '';
        $scenarios = 0;

        $names = [
            'Normal item',
            'Aged Brie',
            'Backstage passes to a TAFKAL80ETC concert',
        ];

        foreach ($names as $name) {
            for ($sellIn = -10; $sellIn <= 19; $sellIn++) {
                for ($quality = 0; $quality <= 40; $quality++) {
                    $item = new Item($name, $sellIn, $quality);
                    $gildedRose = new GildedRose([$item]);

                    for ($day = 0; $day < 3; $day++) {
                        $gildedRose->updateQuality();
                        $reference .= implode(',', [
                            $name,
                            (string) $item->sellIn,
                            (string) $item->quality,
                        ]) . PHP_EOL;
                    }

                    $scenarios++;
                }
            }
        }

        $this->assertSame(3690, $scenarios);
        $this->assertSame(self::GOLDEN_MASTER_SHA256, hash('sha256', $reference));
    }
}
