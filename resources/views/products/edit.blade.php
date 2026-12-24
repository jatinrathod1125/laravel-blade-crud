@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm p-6">
        <h1 class="text-2xl font-bold text-slate-900 mb-1">Edit Product</h1>
        <p class="text-sm text-slate-500 mb-6">Update details for {{ $product->name }}.</p>

        <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('products._form')

            <div class="flex gap-3 mt-8">
                <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-6 py-2.5 rounded-lg">
                    Update Product
                </button>
                <a href="{{ route('products.index') }}"
                   class="px-6 py-2.5 rounded-lg border border-slate-300 hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>
@endsection
