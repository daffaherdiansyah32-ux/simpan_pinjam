<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProdukApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_produk_can_be_created_listed_updated_and_deleted(): void
    {
        $produkData = [
            'nama_produk' => 'Buku Tulis',
            'harga' => 12000,
            'stok' => 10,
            'kategori' => 'Alat Tulis',
        ];

        $createResponse = $this->postJson('/api/produk', $produkData);

        $createResponse
            ->assertCreated()
            ->assertJsonPath('data.nama_produk', 'Buku Tulis');

        $produkId = $createResponse->json('data.id');

        $this->getJson('/api/produk')
            ->assertOk()
            ->assertJsonPath('data.0.id', $produkId);

        $this->putJson('/api/produk/'.$produkId, [
            ...$produkData,
            'harga' => 15000,
        ])
            ->assertOk()
            ->assertJsonPath('data.harga', 15000);

        $this->deleteJson('/api/produk/'.$produkId)->assertOk();

        $this->assertDatabaseMissing('produks', ['id' => $produkId]);
    }

    public function test_produk_api_rejects_invalid_data(): void
    {
        $this->postJson('/api/produk', [
            'nama_produk' => '',
            'harga' => -1,
            'stok' => -1,
            'kategori' => '',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nama_produk', 'harga', 'stok', 'kategori']);

        $this->assertDatabaseCount('produks', 0);
    }

    public function test_home_page_displays_the_ajax_produk_crud_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Aplikasi CRUD Data Produk');
    }
}
