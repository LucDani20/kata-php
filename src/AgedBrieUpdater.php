<?php

declare(strict_types=1);

namespace GildedRose;

final class AgedBrieUpdater implements ItemUpdater
{
    public function update(Item $item): void
    {
        $increase = $item->sellIn <= 0 ? 2 : 1;
        $item->quality = min(50, $item->quality + $increase);
        $item->sellIn = $item->sellIn - 1;
    }
}