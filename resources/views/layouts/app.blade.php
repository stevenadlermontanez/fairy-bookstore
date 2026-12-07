<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'The Moss & Moonlight Bookshop')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&family=Cormorant+Garamond:wght@400;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = { theme: { extend: {
            colors: {
                moss: { DEFAULT: '#4a6b3a', dark: '#2f4a28', deep: '#1f3320', light: '#a9c496' },
                lav: { DEFAULT: '#b9a5e0', soft: '#ece5f8', deep: '#7a5fb0' },
                gold: { DEFAULT: '#d4a94a', soft: '#f3e3b0', deep: '#a37f26' },
                cream: '#fbf6e9'
            },
            fontFamily: { fairy: ['"Cinzel Decorative"', 'serif'], book: ['"Cormorant Garamond"', 'Georgia', 'serif'] }
        } } }
    </script>
    <style>
        body { background: radial-gradient(circle at 15% 10%, #ece5f8 0, transparent 35%),
                           radial-gradient(circle at 85% 30%, #e3edd8 0, transparent 40%), #fbf6e9; }
        @keyframes twinkle { 0%,100% { opacity: .2; transform: scale(.7); } 50% { opacity: 1; transform: scale(1.2); } }
        .sparkle { position: absolute; color: #d4a94a; animation: twinkle 3s infinite; }
    </style>
</head>
<body class="font-book text-moss-deep text-lg min-h-screen">
    <nav class="bg-moss-deep text-cream border-b-4 border-gold">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('products.index') }}" class="font-fairy text-xl sm:text-2xl text-gold-soft">
                ✦ The Moss &amp; Moonlight Bookshop
            </a>
            <div class="flex gap-5 font-semibold">
                <a href="{{ route('products.index') }}" class="hover:text-gold">Shop</a>
                <a href="{{ route('products.create') }}" class="hover:text-gold">Add Book</a>
                <a href="{{ route('products.manage') }}" class="hover:text-gold">Manage</a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="mb-6 p-3 rounded-xl bg-moss-light/60 border border-moss text-moss-deep font-bold">✓ {{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-6 p-3 rounded-xl bg-red-100 border border-red-300 text-red-900">
                <ul class="list-disc ml-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="text-center py-8 text-moss/80 text-base">✦ Once upon a time, there was a very good bookshop ✦</footer>
</body>
</html>
