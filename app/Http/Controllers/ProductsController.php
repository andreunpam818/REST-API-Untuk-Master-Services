<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductsController extends Controller
{
    public function index(): View
    {
        return view('products.index', [
            'products' => Product::query()->orderBy('product_name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedProductData($request);

        DB::transaction(function () use ($validated): void {
            Product::create([
                ...$validated,
                'product_code' => $this->generateProductCode(),
            ]);
        });

        return redirect()->route('services.index')->with('success', 'Product created successfully.');
    }

    public function show(Product $product): View
    {
        return view('products.show', ['product' => $product]);
    }

    public function edit(Product $product): View
    {
        return view('products.edit', ['product' => $product]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($this->validatedProductData($request));

        return redirect()->route('services.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('services.index')->with('success', 'Product deleted successfully.');
    }

    /**
     * Format: PRD-0001, urutan bertambah terus. Dipanggil di dalam transaksi;
     * baris terakhir dikunci agar kode tidak bentrok.
     */
    private function generateProductCode(): string
    {
        $lastCode = Product::query()
            ->where('product_code', 'like', 'PRD-%')
            ->orderByDesc('product_code')
            ->lockForUpdate()
            ->value('product_code');

        $nextSequence = $lastCode ? ((int) substr($lastCode, 4)) + 1 : 1;

        return 'PRD-'.str_pad((string) $nextSequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * @return array{product_name: string, product_price: float, current_stock: int, price: float}
     */
    private function validatedProductData(Request $request): array
    {
        return $request->validate([
            'product_name' => ['required', 'string', 'max:255'],
            'product_price' => ['required', 'numeric', 'min:0'],
            'current_stock' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);
    }
}
