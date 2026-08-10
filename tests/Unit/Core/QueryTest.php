<?php

namespace Tests\Unit\Core;

use App\Models\Order;
use App\Models\Product;
use JetBrains\PhpStorm\NoReturn;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class QueryTest extends TestCase
{
    #[NoReturn]
    #[Test]
    public function itBuildsSelectColumns(): void
    {
        $query = Product::select('name', 'slug', 'price', 'discount')->getQueryObject();
        $script = $query->get();

        $this->assertTrue($query->exists('select'));
        $this->assertStringContainsString('name', $script);
        $this->assertStringContainsString('discount', $script);
        $this->assertStringContainsString('FROM', $script);
        $this->assertStringContainsString(Product::getTableName(), $script);
    }

    #[NoReturn]
    #[Test]
    public function itBuildsJoinsCorrectly(): void
    {
        $query = Order::leftJoin('products', 'orders.product_id', '=', 'products.id')->getQueryObject();
        $script = $query->get();

        $this->assertTrue($query->exists('join'));
        $this->assertStringContainsString('LEFT JOIN', $script);
        $this->assertStringContainsString(Product::getTableName(), $script);
    }

    #[NoReturn]
    #[Test]
    public function itFillBindings(): void
    {
        $query = Product::where('name', 'IN', ['product 1', 'product 2'])->getQueryObject();
        $bindings = $query->getBindings();

        $this->assertContains('product 1', $bindings);
        $this->assertContains('product 2', $bindings);
    }
}
