<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    public function testFoo(): void
    {
        $items = [new Item('foo', 0, 0)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        $this->assertSame('foo', $items[0]->name);
    }

    /**
     * @dataProvider itemProvider
     */
    public function testUpdateQuality(
        string $name,
        int $sellIn,
        int $quality,
        int $expectedSellIn,
        int $expectedQuality
    ): void {
        $items = [new Item($name, $sellIn, $quality)];

        (new GildedRose($items))->updateQuality();

        $this->assertSame($expectedSellIn, $items[0]->sellIn);
        $this->assertSame($expectedQuality, $items[0]->quality);
    }

    public static function itemProvider(): array
    {
        return [
            'standard : -1 par jour' => ['foo', 10, 20, 9, 19],
            // 'standard : -2 à la péremption' => ['foo', 0, 10, SELLIN_ATTENDU, QUALITE_ATTENDUE],
            // 'standard : jamais négatif' => ['foo', 5, 0, SELLIN_ATTENDU, QUALITE_ATTENDUE],
            // 'brie : +1 par jour' => ['Aged Brie', 5, 10, SELLIN_ATTENDU, QUALITE_ATTENDUE],
            // 'brie : plafonné à 50' => ['Aged Brie', 5, 50, SELLIN_ATTENDU, QUALITE_ATTENDUE],
        ];
    }
}