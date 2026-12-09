<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BukuController extends Controller
{
    private array $pesan = [
        'kode.required' => 'Kode wajib diisi.',
        'kode.max' => 'Kode maksimal 10 karakter.',
        'kode.unique' => 'Kode sudah digunakan.',
        'judul.required' => 'Judul wajib diisi.',
        'judul.max' => 'Judul maksimal 255 karakter.',
        'kategori_id.required' => 'Kategori wajib dipilih.',
        'kategori_id.exists' => 'Kategori tidak valid.',
    ];

    public function index(Request $request): View
    {
        $filter = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'kategori_id' => ['nullable', 'integer', 'exists:kategoris,id'],
        ], [
            'cari.max' => 'Pencarian maksimal 100 karakter.',
            'kategori_id.exists' => 'Kategori tidak valid.',
        ]);

        $bukus = Buku::query()
            ->with('kategori')
            ->when($filter['cari'] ?? null, function ($query, string $cari): void {
                $query->where('judul', 'like', '%'.$cari.'%');
            })
            ->when($filter['kategori_id'] ?? null, function ($query, $kategoriId): void {
                $query->where('kategori_id', (int) $kategoriId);
            })
            ->orderBy('id')
            ->get();

        return view('buku.index', [
            'bukus' => $bukus,
            'kategoris' => Kategori::orderBy('nama')->get(),
            'cari' => $filter['cari'] ?? '',
            'kategoriId' => $filter['kategori_id'] ?? null,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('kelola-buku');

        return view('buku.form', [
            'buku' => new Buku,
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('kelola-buku');

        $data = $request->validate([
            'kode' => ['required', 'max:10', 'unique:bukus,kode'],
            'judul' => ['required', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ], $this->pesan);

        Buku::create($data);

        return redirect()->route('buku.index')->with('status', 'Buku ditambahkan.');
    }

    public function edit(Buku $buku): View
    {
        Gate::authorize('kelola-buku');

        return view('buku.form', [
            'buku' => $buku,
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Buku $buku): RedirectResponse
    {
        Gate::authorize('kelola-buku');

        $data = $request->validate([
            'kode' => ['required', 'max:10', Rule::unique('bukus', 'kode')->ignore($buku->id)],
            'judul' => ['required', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ], $this->pesan);

        $buku->update($data);

        return redirect()->route('buku.index')->with('status', 'Buku diperbarui.');
    }

    public function destroy(Buku $buku): RedirectResponse
    {
        Gate::authorize('kelola-buku');

        $buku->delete();

        return redirect()->route('buku.index')->with('status', 'Buku dihapus.');
    }
}
