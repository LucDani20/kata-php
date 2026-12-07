<?php

declare(strict_types=1);

namespace GildedRose;

final class BackstagePassUpdater implements ItemUpdater
{
    public function update(Item $item): void
    {
        if ($item->sellIn <= 0) {
            $item->quality = 0;
        } else {
            $item->quality = min(50, $item->quality + $this->increase($item));
        }

        $item->sellIn = $item->sellIn - 1;
    }

    private function increase(Item $item): int
    {
        if ($item->sellIn <= 5) {
            return 3;
        }

        return $item->sellIn <= 10 ? 2 : 1;
    }
}