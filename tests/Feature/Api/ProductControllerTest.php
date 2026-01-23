<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_can_get_products(): void
    {
        $category = Category::factory()->create();
        $products = Product::factory()->count(5)->create([
            'category_id' => $category->id
        ]);
        
        $response = $this->getJson('/api/products');
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'description',
                        'price',
                        'category_id',
                        'created_at',
                        'updated_at',
                    ]
                ],
                'links',
                'meta',
            ]);
    }
    
    public function test_can_get_single_product(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id
        ]);
        
        $response = $this->getJson("/api/products/{$product->id}");
        
        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'category_id' => $category->id,
                ]
            ]);
    }
    
    public function test_authenticated_user_can_create_product(): void
    {
        Sanctum::actingAs(
            User::factory()->create()
        );
        
        $category = Category::factory()->create();
        
        $productData = [
            'name' => 'Новый товар',
            'description' => 'Описание нового товара',
            'price' => 99.99,
            'category_id' => $category->id,
        ];
        
        $response = $this->postJson('/api/products', $productData);
        
        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'name' => $productData['name'],
                    'description' => $productData['description'],
                    'price' => $productData['price'],
                    'category_id' => $category->id,
                ]
            ]);
        
        $this->assertDatabaseHas('products', [
            'name' => $productData['name'],
            'price' => $productData['price'],
        ]);
    }
    
    public function test_authenticated_user_can_update_product(): void
    {
        Sanctum::actingAs(
            User::factory()->create()
        );
        
        $category1 = Category::factory()->create();
        $category2 = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category1->id
        ]);
        
        $updatedData = [
            'name' => 'Обновленный товар',
            'description' => 'Обновленное описание товара',
            'price' => 199.99,
            'category_id' => $category2->id,
        ];
        
        $response = $this->putJson("/api/products/{$product->id}", $updatedData);
        
        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $product->id,
                    'name' => $updatedData['name'],
                    'description' => $updatedData['description'],
                    'price' => $updatedData['price'],
                    'category_id' => $category2->id,
                ]
            ]);
        
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => $updatedData['name'],
            'price' => $updatedData['price'],
        ]);
    }
    
    public function test_authenticated_user_can_delete_product(): void
    {
        Sanctum::actingAs(
            User::factory()->create()
        );
        
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id
        ]);
        
        $response = $this->deleteJson("/api/products/{$product->id}");
        
        $response->assertStatus(204);
        
        $this->assertSoftDeleted('products', [
            'id' => $product->id
        ]);
    }
    
    public function test_unauthenticated_user_cannot_create_product(): void
    {
        $category = Category::factory()->create();
        
        $productData = [
            'name' => 'Новый товар',
            'description' => 'Описание нового товара',
            'price' => 99.99,
            'category_id' => $category->id,
        ];
        
        $response = $this->postJson('/api/products', $productData);
        
        $response->assertStatus(401);
    }
}
