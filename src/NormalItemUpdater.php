<?php

declare(strict_types=1);

namespace GildedRose;

final class NormalItemUpdater implements ItemUpdater
{
    public function update(Item $item): void
    {
        $degradation = $item->sellIn <= 0 ? 2 : 1;
        $item->quality = max(0, $item->quality - $degradation);
        $item->sellIn = $item->sellIn - 1;
    }
}