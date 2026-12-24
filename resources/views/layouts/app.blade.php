<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Products') | Laravel CRUD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 min-h-screen text-slate-800">

    {{-- top navbar --}}
    <nav class="bg-white shadow-sm">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('products.index') }}" class="text-lg font-bold text-slate-900">
                📦 Product Manager
            </a>
            <a href="{{ route('products.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
                + Add Product
            </a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8">

        {{-- success flash message --}}
        @if (session('success'))
            <div id="flashMessage" class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                ✅ {{ session('success') }}
            </div>
        @endif

        {{-- toast for ajax actions, hidden by default --}}
        <div id="toast" class="hidden mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg"></div>

        @yield('content')
    </main>

    <footer class="text-center text-sm text-slate-400 pb-8">
        Built with Laravel Blade + Tailwind CSS + jQuery
    </footer>

    {{-- jQuery from CDN, simple and enough for this project --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        // send csrf token with every ajax request
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        // small helper to show success message without page reload
        function showToast(message) {
            $('#toast').text('✅ ' + message).removeClass('hidden').hide().fadeIn();
            setTimeout(function () { $('#toast').fadeOut(); }, 3000);
        }

        // auto hide normal flash message after 3 seconds
        setTimeout(function () { $('#flashMessage').fadeOut(); }, 3000);
    </script>

    @stack('scripts')
</body>
</html>
