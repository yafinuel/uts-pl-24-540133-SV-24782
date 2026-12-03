<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RestockPlanTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->category = Category::factory()->create();
    }

    public function test_tolak_akses_tanpa_token(): void
    {
        $this->getJson('/api/restock-plans')->assertStatus(401);
    }

    public function test_ac1_berhasil_tambah_dan_lihat_rencana_restock(): void
    {
        Sanctum::actingAs($this->user);
        $product = Product::factory()->create([
            'category_id' => $this->category->id,
            'stock' => 4,
        ]);

        $response = $this->postJson('/api/restock-plans', [
            'product_id' => $product->id,
            'target_qty' => 20,
            'notes' => 'Beli ke Supplier Jaya',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.product_id', $product->id)
            ->assertJsonPath('data.target_qty', 20)
            ->assertJsonPath('data.notes', 'Beli ke Supplier Jaya');

        $this->assertDatabaseHas('restock_plans', [
            'user_id' => $this->user->id,
            'product_id' => $product->id,
            'target_qty' => 20,
        ]);

        $this->getJson('/api/restock-plans')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_ac2_tolak_produk_dengan_stok_masih_aman(): void
    {
        Sanctum::actingAs($this->user);
        $product = Product::factory()->create([
            'category_id' => $this->category->id,
            'stock' => 10,
        ]);

        $this->postJson('/api/restock-plans', [
            'product_id' => $product->id,
            'target_qty' => 15,
        ])->assertStatus(422);
    }

    public function test_ac3_tolak_permintaan_keenam_karena_kuota_maksimal_lima(): void
    {
        Sanctum::actingAs($this->user);
        $products = Product::factory()->count(6)->create([
            'category_id' => $this->category->id,
            'stock' => 3,
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/restock-plans', [
                'product_id' => $products[$i]->id,
                'target_qty' => 10,
            ])->assertStatus(201);
        }

        $this->postJson('/api/restock-plans', [
            'product_id' => $products[5]->id,
            'target_qty' => 10,
        ])->assertStatus(422);
    }

    public function test_ac4_tolak_duplikasi_produk_dan_target_qty_tidak_valid(): void
    {
        Sanctum::actingAs($this->user);
        $product = Product::factory()->create([
            'category_id' => $this->category->id,
            'stock' => 2,
        ]);

        $this->postJson('/api/restock-plans', [
            'product_id' => $product->id,
            'target_qty' => 10,
        ])->assertStatus(201);

        $this->postJson('/api/restock-plans', [
            'product_id' => $product->id,
            'target_qty' => 5,
        ])->assertStatus(422);

        $other = Product::factory()->create([
            'category_id' => $this->category->id,
            'stock' => 2,
        ]);

        $this->postJson('/api/restock-plans', [
            'product_id' => $other->id,
            'target_qty' => 0,
        ])->assertStatus(422);
    }

    public function test_ac5_tolak_produk_tidak_ditemukan_dan_hapus_rencana_restock(): void
    {
        Sanctum::actingAs($this->user);

        $this->postJson('/api/restock-plans', [
            'product_id' => 999999,
            'target_qty' => 10,
        ])->assertStatus(404);

        $product = Product::factory()->create([
            'category_id' => $this->category->id,
            'stock' => 2,
        ]);

        $created = $this->postJson('/api/restock-plans', [
            'product_id' => $product->id,
            'target_qty' => 12,
        ])->assertStatus(201);

        $planId = $created->json('data.id');

        $this->deleteJson("/api/restock-plans/{$planId}")
            ->assertStatus(200);

        $this->assertDatabaseMissing('restock_plans', [
            'id' => $planId,
        ]);

        $this->deleteJson('/api/restock-plans/999999')
            ->assertStatus(404);
    }
}
