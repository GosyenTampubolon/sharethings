<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ItemController extends Controller
{
    // Menampilkan daftar barang milik pengguna
    public function index()
    {
        $items = Item::with(['category', 'images'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('items.index', compact('items'));
    }

    // Menampilkan formulir tambah barang
    public function create()
    {
        $categories = Category::all();

        return view('items.create', compact('categories'));
    }

    // Menyimpan barang baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'condition' => 'required|in:new,good,fair',
            'price_per_day' => 'required|integer|min:1',
            'deposit_amount' => 'nullable|integer|min:0',
            'pickup_location' => 'required|string|max:255',
            'images' => 'required|array|min:1|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $item = Item::create([
            'user_id' => auth()->id(),
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']).'-'.Str::random(6),
            'description' => $validated['description'],
            'condition' => $validated['condition'],
            'price_per_day' => $validated['price_per_day'],
            'deposit_amount' => $validated['deposit_amount'] ?? 0,
            'pickup_location' => $validated['pickup_location'],
            'status' => 'active',
        ]);

        foreach ($request->file('images') as $index => $image) {
            $path = $image->store('items', 'public');

            $item->images()->create([
                'image_path' => $path,
                'is_primary' => $index === 0,
            ]);
        }

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    // Menampilkan formulir edit
    public function edit(Item $item)
    {
        abort_unless($item->user_id === auth()->id(), 403);

        $categories = Category::all();
        $item->load('images');

        return view('items.edit', compact('item', 'categories'));
    }

    // Memperbarui barang
    public function update(Request $request, Item $item)
    {
        abort_unless($item->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'condition' => 'required|in:new,good,fair',
            'price_per_day' => 'required|integer|min:1',
            'deposit_amount' => 'nullable|integer|min:0',
            'pickup_location' => 'required|string|max:255',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $item->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']).'-'.Str::random(6),
            'description' => $validated['description'],
            'condition' => $validated['condition'],
            'price_per_day' => $validated['price_per_day'],
            'deposit_amount' => $validated['deposit_amount'] ?? 0,
            'pickup_location' => $validated['pickup_location'],
        ]);

        if ($request->hasFile('images')) {
            $currentImages = $item->images()->count();

            if ($currentImages + count($request->file('images')) > 5) {
                return back()
                    ->withErrors(['images' => 'Maksimal 5 foto untuk setiap barang.'])
                    ->withInput();
            }

            foreach ($request->file('images') as $image) {
                $path = $image->store('items', 'public');

                $item->images()->create([
                    'image_path' => $path,
                    'is_primary' => $currentImages === 0,
                ]);

                $currentImages++;
            }
        }

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil diperbarui!');
    }

    // Menampilkan detail barang
    public function show(Item $item)
    {
        abort_unless($item->status === 'active', 404);

        $item->load(['owner', 'category', 'images']);

        return view('items.show', compact('item'));
    }

    // Menghapus barang
    public function destroy(Item $item)
    {
        abort_unless($item->user_id === auth()->id(), 403);

        if ($item->rentals()->exists()) {
            return back()->withErrors([
                'item' => 'Barang tidak dapat dihapus karena sudah memiliki riwayat penyewaan.',
            ]);
        }

        foreach ($item->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $item->delete();

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil dihapus!');
    }
}
