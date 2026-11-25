<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class BukuControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_pembaca_cannot_create_a_book(): void
    {
        $user = User::factory()->create(['role' => 'pembaca']);
        Kategori::create(['nama' => 'Novel']);

        $this->actingAs($user)
            ->post(route('buku.store'), [
                'kode' => 'BK001',
                'judul' => 'Buku Pembaca',
                'kategori_id' => Kategori::firstOrFail()->id,
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('bukus', ['kode' => 'BK001']);
    }

    public function test_admin_can_create_a_book(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $kategori = Kategori::create(['nama' => 'Teknologi']);

        $this->actingAs($user)
            ->post(route('buku.store'), [
                'kode' => 'BK002',
                'judul' => 'Laravel',
                'kategori_id' => $kategori->id,
            ])
            ->assertRedirect(route('buku.index'))
            ->assertSessionHas('status', 'Buku ditambahkan.');

        $this->assertDatabaseHas('bukus', [
            'kode' => 'BK002',
            'judul' => 'Laravel',
            'kategori_id' => $kategori->id,
        ]);
    }
}
