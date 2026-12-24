@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Products</h1>
            <p class="text-sm text-slate-500">Total {{ $products->total() }} products</p>
        </div>
    </div>

    {{-- search + filter --}}
    <form id="searchForm" method="GET" action="{{ route('products.index') }}"
          class="bg-white rounded-xl shadow-sm p-4 mb-6 flex flex-col sm:flex-row gap-3">
        <input type="text" id="searchInput" name="search" autocomplete="off" value="{{ request('search') }}"
               placeholder="Search by name, SKU or category... (live search)"
               class="flex-1 border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">

        <select id="categoryFilter" name="category"
                class="border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">All Categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected(request('category') == $category)>
                    {{ $category }}
                </option>
            @endforeach
        </select>

        <button class="bg-slate-900 text-white px-5 py-2 rounded-lg hover:bg-slate-700">Search</button>
        @if (request('search') || request('category'))
            <a href="{{ route('products.index') }}" class="px-4 py-2 text-slate-600 hover:text-slate-900">Clear</a>
        @endif
    </form>

    <div id="productTable">
        @include('products._table')
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {

        let searchTimer;

        // load table html from server using ajax
        function loadProducts() {
            $.ajax({
                url: "{{ route('products.index') }}",
                type: "GET",
                data: {
                    search: $('#searchInput').val(),
                    category: $('#categoryFilter').val()
                },
                success: function (html) {
                    $('#productTable').html(html);
                }
            });
        }

        // live search - wait a little after typing so we don't call ajax on every key
        $('#searchInput').on('keyup', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(loadProducts, 400);
        });

        // category filter also works with ajax, no page reload
        $('#categoryFilter').on('change', loadProducts);

        // normal search button still works, but prevent full page reload
        $('#searchForm').on('submit', function (e) {
            e.preventDefault();
            loadProducts();
        });

        // pagination links inside table - load with ajax too
        $(document).on('click', '#productTable .pagination a, #productTable nav a', function (e) {
            e.preventDefault();
            $.get($(this).attr('href'), function (html) {
                $('#productTable').html(html);
            });
        });

        // delete with ajax, row fades out after success
        $(document).on('click', '.delete-btn', function () {
            let button = $(this);

            if (!confirm('Delete "' + button.data('name') + '"?')) {
                return;
            }

            $.ajax({
                url: button.data('url'),
                type: "POST",
                data: { _method: 'DELETE' },
                success: function (response) {
                    button.closest('tr').fadeOut(400, function () {
                        $(this).remove();
                    });
                    showToast(response.message);
                },
                error: function () {
                    alert('Something went wrong, product not deleted.');
                }
            });
        });
    });
</script>
@endpush
