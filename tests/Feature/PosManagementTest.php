<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_user_from_dashboard_menu(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this
            ->actingAs($admin)
            ->post('/users', [
                'name' => 'Petugas Toko',
                'email' => 'petugas@example.com',
                'role' => User::ROLE_PETUGAS,
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

        $response->assertRedirect('/users');

        $this->assertDatabaseHas('users', [
            'email' => 'petugas@example.com',
            'role' => User::ROLE_PETUGAS,
        ]);
    }

    public function test_petugas_cannot_access_user_management(): void
    {
        $petugas = User::factory()->create([
            'role' => User::ROLE_PETUGAS,
        ]);

        $this->actingAs($petugas)->get('/users')->assertForbidden();
        $this->actingAs($petugas)->get('/users/create')->assertForbidden();
    }

    public function test_admin_can_create_product_and_search_it(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);
        $category = Category::query()->create([
            'category_name' => 'Minuman',
            'description' => 'Minuman kemasan',
        ]);

        $response = $this
            ->actingAs($admin)
            ->post('/products', [
                'category_id' => $category->id,
                'product_name' => 'Teh Botol',
                'price' => 5000,
                'stock' => 24,
                'unit' => 'botol',
            ]);

        $response->assertRedirect('/products');

        $this->assertDatabaseHas('products', [
            'product_name' => 'Teh Botol',
        ]);

        $this->actingAs($admin)
            ->get('/products?search=Teh')
            ->assertOk()
            ->assertSee('Teh Botol');
    }

    public function test_transaction_creation_decreases_stock_and_records_total(): void
    {
        $petugas = User::factory()->create([
            'role' => User::ROLE_PETUGAS,
        ]);
        $category = Category::query()->create([
            'category_name' => 'Snack',
            'description' => 'Makanan ringan',
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'product_name' => 'Keripik Singkong',
            'price' => 12000,
            'stock' => 10,
            'unit' => 'pcs',
        ]);

        $response = $this
            ->actingAs($petugas)
            ->post('/transactions', [
                'date' => '2026-05-19',
                'customer_name' => 'Budi',
                'status' => 'sudah',
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 3],
                ],
            ]);

        $transaction = Transaction::query()->first();

        $response->assertRedirect(route('transactions.show', $transaction));
        $this->assertNotNull($transaction);
        $this->assertSame('Budi', $transaction->customer_name);
        $this->assertSame('36000.00', $transaction->total_price);
        $this->assertSame($petugas->id, $transaction->user_id);
        $this->assertStringStartsWith('INV-20260519-', $transaction->invoice_number);
        $this->assertStringStartsWith('TRX-', $transaction->transaction_no);

        $product->refresh();
        $this->assertSame('7.00', $product->stock);
        $this->assertDatabaseHas('transactions_details', [
            'transaction_id' => $transaction->id,
            'product_id' => $product->id,
            'subtotal' => 36000,
        ]);
    }

    public function test_transaction_update_restores_old_stock_before_applying_new_items(): void
    {
        $petugas = User::factory()->create([
            'role' => User::ROLE_PETUGAS,
        ]);
        $category = Category::query()->create([
            'category_name' => 'ATK',
            'description' => 'Alat tulis',
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'product_name' => 'Pensil 2B',
            'price' => 3000,
            'stock' => 20,
            'unit' => 'pcs',
        ]);

        $transaction = Transaction::query()->create([
            'invoice_number' => 'INV-20260519-001',
            'transaction_no' => 'TRX-20260519090000-01',
            'user_id' => $petugas->id,
            'date' => '2026-05-19',
            'customer_name' => 'Sinta',
            'total_price' => 15000,
            'status' => 'sudah',
        ]);

        $transaction->details()->create([
            'product_id' => $product->id,
            'quantity' => 5,
            'unit_price' => 3000,
            'subtotal' => 15000,
        ]);
        $product->decrement('stock', 5);

        $response = $this
            ->actingAs($petugas)
            ->put("/transactions/{$transaction->id}", [
                'date' => '2026-05-20',
                'customer_name' => 'Sinta Update',
                'status' => 'belum',
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 2],
                ],
            ]);

        $response->assertRedirect(route('transactions.show', $transaction));

        $transaction->refresh();
        $product->refresh();

        $this->assertSame('Sinta Update', $transaction->customer_name);
        $this->assertSame('belum', $transaction->status);
        $this->assertSame('6000.00', $transaction->total_price);
        $this->assertSame('18.00', $product->stock);
        $this->assertDatabaseHas('transactions_details', [
            'transaction_id' => $transaction->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'subtotal' => 6000,
        ]);
    }
}
