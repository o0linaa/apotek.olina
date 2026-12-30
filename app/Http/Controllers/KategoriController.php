<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class KategoriController extends Controller
{
    public function index()
    {
       $kategoris = Kategori::all();
        return view('kategori.index', compact('kategoris')); 
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori',
            'keterangan'    => 'nullable|string',
        ]);

        try {
            Kategori::create($validated);

            return redirect()->route('kategori.index')
                ->with('success', 'Kategori obat berhasil disimpan.');
        } catch (Throwable $e) {
            Log::error('Gagal menyimpan kategori obat: ' . $e->getMessage(), [
                'exception' => $e,
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan kategori obat.');
        }
    }

    public function show($id_kategori)
    {
        $kategori = Kategori::findOrFail($id_kategori);
        return view('kategori.show', compact('kategori'));
    }

    public function edit($id_kategori)
    {
        $kategori = Kategori::findOrFail($id_kategori);
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id_kategori): RedirectResponse
    {
        $kategori = Kategori::findOrFail($id_kategori);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori,' . $kategori->id_kategori . ',id_kategori',
            'keterangan'    => 'nullable|string',
        ]);

        try {
            $kategori->update($validated);

            return redirect()->route('kategori.index')
                ->with('success', 'Kategori berhasil diperbarui!');
        } catch (Throwable $e) {
            Log::error('Gagal memperbarui kategori obat: ' . $e->getMessage(), [
                'id_kategori' => $id_kategori,
                'exception'   => $e,
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui kategori obat.');
        }
    }

    public function destroy($id_kategori)
    {
        $kategori = Kategori::findOrFail($id_kategori);
        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}