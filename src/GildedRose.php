<?php

declare(strict_types=1);

namespace GildedRose;

require_once __DIR__ . '/NullPointerException.php';

final class GildedRose
{
    private ItemUpdaterFactory $itemUpdaterFactory;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private ?array $items
    ) {
        if ($this->items === null) {
            throw new \NullPointerException('Item inventory cannot be null');
        }

        foreach ($this->items as $item) {
            if ($item === null) {
                throw new \NullPointerException('Item cannot be null');
            }

            if (trim($item->name) === '') {
                throw new \NullPointerException('Item name cannot be null or empty');
            }
        }

        $this->itemUpdaterFactory = new ItemUpdaterFactory();
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->itemUpdaterFactory->forItem($item)->update($item);
        }
    }
}
