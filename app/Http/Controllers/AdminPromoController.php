<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPromoController extends Controller
{
    // Menampilkan daftar banner promo
    public function index()
    {
        $promos = Promo::orderBy('sort_order')
            ->latest()
            ->paginate(10);

        return view('admin.promos.index', compact('promos'));
    }

    public function create()
    {
        return view('admin.promos.create');
    }

    // Menyiapkan banner baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'background_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'Judul banner wajib diisi.',
            'background_image.required' => 'Gambar banner wajib diunggah.',
            'background_image.image' => 'File harus berupa gambar.',
            'background_image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'background_image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        $validated['background_image'] = $request
            ->file('background_image')
            ->store('promos', 'public');

        Promo::create($validated);

        return redirect()
            ->route('admin.promos.index')
            ->with('success', 'Banner promo berhasil ditambahkan.');
    }

    public function edit(Promo $promo)
    {
        return view('admin.promos.edit', compact('promo'));
    }

    // Memperbarui banner
    public function update(Request $request, Promo $promo)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'background_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'Judul banner wajib diisi.',
            'background_image.image' => 'File harus berupa gambar.',
            'background_image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'background_image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('background_image')) {
            $newImage = $request->file('background_image')
                ->store('promos', 'public');

            if ($promo->background_image) {
                Storage::disk('public')->delete($promo->background_image);
            }

            $validated['background_image'] = $newImage;
        }

        $promo->update($validated);

        return redirect()
            ->route('admin.promos.index')
            ->with('success', 'Banner promo berhasil diperbarui.');
    }

    /**
     * Menghapus banner.
     */
    public function destroy(Promo $promo)
    {
        if ($promo->background_image) {
            Storage::disk('public')->delete($promo->background_image);
        }

        $promo->delete();

        return redirect()
            ->route('admin.promos.index')
            ->with('success', 'Banner promo berhasil dihapus.');
    }
}
