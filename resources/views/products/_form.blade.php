{{-- shared form for create and edit, so we don't repeat same code twice --}}
<div class="grid sm:grid-cols-2 gap-5">

    <div>
        <label class="block text-sm font-medium mb-1">Product Name *</label>
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}"
               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('name') border-red-500 @else border-slate-300 @enderror">
        @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">SKU *</label>
        <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}" placeholder="SKU-1001"
               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('sku') border-red-500 @else border-slate-300 @enderror">
        @error('sku') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Category *</label>
        <select name="category"
                class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            @foreach (['Electronics', 'Fashion', 'Home', 'Sports', 'Books'] as $category)
                <option value="{{ $category }}"
                    @selected(old('category', $product->category ?? '') == $category)>
                    {{ $category }}
                </option>
            @endforeach
        </select>
        @error('category') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1">Price (₹) *</label>
            <input type="number" step="0.01" min="0" name="price"
                   value="{{ old('price', $product->price ?? '') }}"
                   class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            @error('price') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Stock *</label>
            <input type="number" min="0" name="stock"
                   value="{{ old('stock', $product->stock ?? 0) }}"
                   class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            @error('stock') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="sm:col-span-2">
        <label class="block text-sm font-medium mb-1">Description</label>
        <textarea name="description" rows="3"
                  class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Product Image</label>
        <input type="file" id="imageInput" name="image" accept="image/*"
               class="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white">
        @error('image') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        {{-- preview image, updates with jQuery when file is selected --}}
        <img id="imagePreview"
             src="{{ isset($product) && $product->image_url ? $product->image_url : '' }}"
             class="mt-3 w-24 h-24 rounded-lg object-cover {{ isset($product) && $product->image_url ? '' : 'hidden' }}"
             alt="Image preview">
    </div>

    <div class="flex items-center gap-2 pt-6">
        <input type="checkbox" name="is_active" value="1" id="is_active"
               @checked(old('is_active', $product->is_active ?? true))
               class="w-4 h-4 text-indigo-600 rounded">
        <label for="is_active" class="text-sm font-medium">Active product</label>
    </div>
</div>

@push('scripts')
<script>
    // show selected image preview before uploading
    $('#imageInput').on('change', function () {
        let file = this.files[0];

        if (file) {
            let reader = new FileReader();
            reader.onload = function (e) {
                $('#imagePreview').attr('src', e.target.result).removeClass('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
