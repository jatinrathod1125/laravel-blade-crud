{{-- product table partial, also returned alone for ajax live search --}}
<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-slate-50 text-left text-slate-500 border-b">
                <th class="px-4 py-3 font-medium">Product</th>
                <th class="px-4 py-3 font-medium">SKU</th>
                <th class="px-4 py-3 font-medium">Category</th>
                <th class="px-4 py-3 font-medium">Price</th>
                <th class="px-4 py-3 font-medium">Stock</th>
                <th class="px-4 py-3 font-medium">Status</th>
                <th class="px-4 py-3 font-medium text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr id="product-row-{{ $product->id }}" class="border-b last:border-0 hover:bg-slate-50">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            @if ($product->image_url)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                     class="w-10 h-10 rounded-lg object-cover">
                            @else
                                <div class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold">
                                    {{ strtoupper(substr($product->name, 0, 1)) }}
                                </div>
                            @endif
                            <span class="font-medium text-slate-900">{{ $product->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-slate-500">{{ $product->sku }}</td>
                    <td class="px-4 py-3">
                        <span class="bg-slate-100 px-2 py-1 rounded-full text-xs">{{ $product->category }}</span>
                    </td>
                    <td class="px-4 py-3 font-medium">₹{{ number_format($product->price, 2) }}</td>
                    <td class="px-4 py-3">
                        @if ($product->stock == 0)
                            <span class="text-red-600 font-medium">Out of stock</span>
                        @else
                            {{ $product->stock }}
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if ($product->is_active)
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">Active</span>
                        @else
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs font-medium">Inactive</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('products.show', $product) }}"
                               class="text-indigo-600 hover:underline">View</a>
                            <a href="{{ route('products.edit', $product) }}"
                               class="text-amber-600 hover:underline">Edit</a>
                            <button type="button" class="delete-btn text-red-600 hover:underline"
                                        data-url="{{ route('products.destroy', $product) }}"
                                        data-name="{{ $product->name }}">Delete</button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-12 text-center text-slate-500">
                        No products found.
                        <a href="{{ route('products.create') }}" class="text-indigo-600 hover:underline">Add your first product</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $products->links() }}
</div>
