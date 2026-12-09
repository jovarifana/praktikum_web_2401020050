<?php

namespace Tests\Feature;

use App\Models\Buku;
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

    public function test_pembaca_can_filter_books_by_title(): void
    {
        $user = User::factory()->create(['role' => 'pembaca']);
        $kategori = Kategori::create(['nama' => 'Pemrograman']);

        Buku::create([
            'kode' => 'BK001',
            'judul' => 'Dasar PHP',
            'kategori_id' => $kategori->id,
        ]);
        Buku::create([
            'kode' => 'BK002',
            'judul' => 'Belajar Laravel',
            'kategori_id' => $kategori->id,
        ]);

        $this->actingAs($user)
            ->get(route('buku.index', ['cari' => ' Laravel ']))
            ->assertOk()
            ->assertSeeText('BK002')
            ->assertSeeText('Belajar Laravel')
            ->assertDontSeeText('BK001')
            ->assertDontSeeText('Dasar PHP')
            ->assertDontSeeText('Aksi');
    }

    public function test_pembaca_sees_books_ordered_by_code(): void
    {
        $user = User::factory()->create(['role' => 'pembaca']);
        $kategori = Kategori::create(['nama' => 'Pemrograman']);

        Buku::create([
            'kode' => 'BK002',
            'judul' => 'Belajar Laravel',
            'kategori_id' => $kategori->id,
        ]);
        Buku::create([
            'kode' => 'BK001',
            'judul' => 'Dasar PHP',
            'kategori_id' => $kategori->id,
        ]);

        $this->actingAs($user)
            ->get(route('buku.index'))
            ->assertOk()
            ->assertSeeInOrder(['BK001', 'BK002']);
    }

    public function test_admin_can_filter_books_by_category(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $pemrograman = Kategori::create(['nama' => 'Pemrograman']);
        $jaringan = Kategori::create(['nama' => 'Jaringan']);

        Buku::create([
            'kode' => 'BK001',
            'judul' => 'Dasar PHP',
            'kategori_id' => $pemrograman->id,
        ]);
        Buku::create([
            'kode' => 'BK002',
            'judul' => 'Belajar Laravel',
            'kategori_id' => $pemrograman->id,
        ]);
        Buku::create([
            'kode' => 'BK003',
            'judul' => 'Dasar Routing',
            'kategori_id' => $jaringan->id,
        ]);

        $this->actingAs($user)
            ->get(route('buku.index', ['kategori_id' => $pemrograman->id]))
            ->assertOk()
            ->assertSeeText('BK001')
            ->assertSeeText('BK002')
            ->assertDontSeeText('BK003')
            ->assertSeeText('Aksi');
    }

    public function test_search_rejects_more_than_100_characters(): void
    {
        $user = User::factory()->create(['role' => 'pembaca']);

        $this->actingAs($user)
            ->get(route('buku.index', ['cari' => str_repeat('a', 101)]))
            ->assertSessionHasErrors([
                'cari',
            ]);
    }

    public function test_invalid_category_id_is_rejected(): void
    {
        $user = User::factory()->create(['role' => 'pembaca']);

        $this->actingAs($user)
            ->get(route('buku.index', ['kategori_id' => 999999]))
            ->assertSessionHasErrors([
                'kategori_id',
            ]);
    }

    public function test_pembaca_cannot_open_create_form(): void
    {
        $user = User::factory()->create(['role' => 'pembaca']);

        $this->actingAs($user)
            ->get(route('buku.create'))
            ->assertForbidden();
    }
}
