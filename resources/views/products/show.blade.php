@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <a href="{{ route('products.index') }}" class="text-indigo-600 hover:underline text-sm">← Back to products</a>

    <div class="mt-4 bg-white rounded-xl shadow-sm p-6 grid sm:grid-cols-3 gap-8">
        <div>
            @if ($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                     class="w-full rounded-xl object-cover">
            @else
                <div class="w-full aspect-square rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-6xl font-bold">
                    {{ strtoupper(substr($product->name, 0, 1)) }}
                </div>
            @endif
        </div>

        <div class="sm:col-span-2">
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900">{{ $product->name }}</h1>
                    <p class="text-slate-500 mt-1">{{ $product->sku }} · {{ $product->category }}</p>
                </div>
                @if ($product->is_active)
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">Active</span>
                @else
                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-medium">Inactive</span>
                @endif
            </div>

            <p class="text-3xl font-bold text-indigo-600 mt-6">₹{{ number_format($product->price, 2) }}</p>
            <p class="text-slate-600 mt-2">
                Stock: <span class="font-medium">{{ $product->stock }}</span>
                @if ($product->stock == 0)
                    <span class="text-red-600">(Out of stock)</span>
                @endif
            </p>

            @if ($product->description)
                <h2 class="font-semibold mt-6 mb-2">Description</h2>
                <p class="text-slate-600 leading-relaxed">{{ $product->description }}</p>
            @endif

            <p class="text-sm text-slate-400 mt-6">
                Added on {{ $product->created_at->format('d M Y') }}
            </p>

            <div class="flex gap-3 mt-8">
                <a href="{{ route('products.edit', $product) }}"
                   class="bg-amber-500 hover:bg-amber-600 text-white font-medium px-6 py-2.5 rounded-lg">Edit</a>
                <form method="POST" action="{{ route('products.destroy', $product) }}"
                      onsubmit="return confirm('Delete this product?')">
                    @csrf
                    @method('DELETE')
                    <button class="bg-red-600 hover:bg-red-700 text-white font-medium px-6 py-2.5 rounded-lg">Delete</button>
                </form>
            </div>
        </div>
    </div>
@endsection
