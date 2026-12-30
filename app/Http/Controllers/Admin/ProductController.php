<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('name')->get();
        $query = Product::with('category');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->query('category')) {
            $query->where('category_id', $categoryId);
        }

        if ($status = $request->query('status')) {
            if (in_array($status, ['Aktif', 'Tidak Aktif'], true)) {
                $query->where('status', $status);
            }
        }

        if ($request->query('stock') === 'low') {
            $query->where('stock', '<=', 5);
        } elseif ($request->query('stock') === 'out') {
            $query->where('stock', 0);
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        return view('admin.products.index', compact('products', 'categories', 'search'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $units = config('frozensea.product_units', ['pack', 'kg', 'ekor', 'bungkus', 'box']);

        return view('admin.products.form', [
            'product' => new Product(['status' => 'Aktif', 'stock' => 0, 'unit' => 'pack']),
            'categories' => $categories,
            'units' => $units,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeProductImage($request->file('image'));
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::orderBy('name')->get();
        $units = config('frozensea.product_units', ['pack', 'kg', 'ekor', 'bungkus', 'box']);

        return view('admin.products.form', compact('product', 'categories', 'units'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product);
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $newImage = $this->storeProductImage($request->file('image'));
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $newImage;
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function updateStock(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'stock' => ['required', 'integer', 'min:0'],
        ], [
            'stock.required' => 'Jumlah stok wajib diisi.',
            'stock.integer' => 'Stok harus berupa angka bulat.',
            'stock.min' => 'Stok tidak boleh bernilai negatif.',
        ]);

        $product->update(['stock' => (int) $validated['stock']]);

        return back()->with('success', "Stok \"{$product->name}\" diperbarui menjadi {$product->stock} {$product->unit}.");
    }

    public function toggleFeatured(Product $product): RedirectResponse
    {
        $product->update(['is_featured' => ! $product->is_featured]);

        $state = $product->is_featured ? 'ditandai sebagai Produk Unggulan' : 'dihapus dari Produk Unggulan';
        return back()->with('success', "\"{$product->name}\" berhasil {$state}.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        // Menggunakan soft delete agar riwayat pesanan tetap utuh (PRD Section 6.3)
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', "Produk \"{$product->name}\" berhasil dihapus (arsip soft delete). Riwayat pesanan tetap utuh.");
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:3000'],
            'price' => ['required', 'integer', 'min:1'],
            'weight' => ['required', 'integer', 'min:1'],
            'unit' => ['required', 'string', 'max:50'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['Aktif', 'Tidak Aktif'])],
            'image' => [
                $product ? 'nullable' : 'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
            'name.required' => 'Nama produk wajib diisi.',
            'description.required' => 'Deskripsi produk wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'price.integer' => 'Harga harus berupa bilangan bulat rupiah.',
            'price.min' => 'Harga harus lebih dari 0.',
            'weight.required' => 'Berat wajib diisi (dalam gram).',
            'weight.min' => 'Berat minimal 1 gram.',
            'unit.required' => 'Satuan wajib diisi.',
            'stock.required' => 'Stok wajib diisi.',
            'stock.min' => 'Stok tidak boleh negatif.',
            'status.required' => 'Status wajib dipilih.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Gambar produk harus berformat JPG atau PNG.',
            'image.max' => 'Ukuran gambar produk maksimal 2 MB.',
        ]);
    }

    private function storeProductImage($file): string
    {
        $filename = 'product_' . now()->format('YmdHis') . '_' . Str::random(8) . '.' . strtolower($file->getClientOriginalExtension());
        return $file->storeAs('products', $filename, 'public');
    }
}
