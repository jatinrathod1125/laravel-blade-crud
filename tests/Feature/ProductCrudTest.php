<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_list_page_loads(): void
    {
        Product::factory()->count(3)->create();

        $this->get(route('products.index'))->assertOk();
    }

    public function test_can_create_product(): void
    {
        $response = $this->post(route('products.store'), [
            'name' => 'Test Product',
            'sku' => 'SKU-TEST-1',
            'category' => 'Electronics',
            'price' => 499,
            'stock' => 10,
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', ['sku' => 'SKU-TEST-1']);
    }

    public function test_sku_must_be_unique(): void
    {
        Product::factory()->create(['sku' => 'SKU-DUP']);

        $this->post(route('products.store'), [
            'name' => 'Another',
            'sku' => 'SKU-DUP',
            'category' => 'Home',
            'price' => 100,
            'stock' => 1,
        ])->assertSessionHasErrors('sku');
    }

    public function test_can_update_and_delete_product(): void
    {
        $product = Product::factory()->create();

        $this->put(route('products.update', $product), [
            'name' => 'Updated Name',
            'sku' => $product->sku,
            'category' => $product->category,
            'price' => 999,
            'stock' => 5,
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', ['name' => 'Updated Name']);

        $this->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_ajax_delete_returns_json(): void
    {
        $product = Product::factory()->create();

        $this->deleteJson(route('products.destroy', $product))
            ->assertOk()
            ->assertJson(['message' => 'Product deleted successfully.']);

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
