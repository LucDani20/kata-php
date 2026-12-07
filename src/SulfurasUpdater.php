<?php

declare(strict_types=1);

namespace GildedRose;

final class SulfurasUpdater implements ItemUpdater
{
    public function update(Item $item): void
    {
        // Sulfuras ne perd jamais de qualité et n'a pas de date de péremption.
    }
}