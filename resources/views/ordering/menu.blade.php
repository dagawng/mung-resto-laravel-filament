<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $restaurant->name }} — Digital Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">
    {{-- Header Banner --}}
    <header class="bg-gradient-to-r from-amber-600 to-orange-600 py-8 px-4 text-center shadow-lg relative">
        <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white">{{ $restaurant->name }}</h1>
        <p class="text-amber-100 mt-1 text-sm md:text-base">📍 {{ $restaurant->address ?? 'Main Dining' }} · 📞 {{ $restaurant->phone }}</p>
        
        <div class="flex justify-center gap-2 mt-4">
            <a href="{{ route('lang.switch', 'en') }}" class="px-3.5 py-1 text-xs rounded-full font-bold transition-all {{ app()->getLocale() === 'en' ? 'bg-slate-950 text-amber-400 shadow-md' : 'bg-amber-700/60 text-white hover:bg-amber-800' }}">🇬🇧 English</a>
            <a href="{{ route('lang.switch', 'my') }}" class="px-3.5 py-1 text-xs rounded-full font-bold transition-all {{ app()->getLocale() === 'my' ? 'bg-slate-950 text-amber-400 shadow-md' : 'bg-amber-700/60 text-white hover:bg-amber-800' }}">🇲🇲 မြန်မာ</a>
        </div>
    </header>

    {{-- Main Container --}}
    <main class="max-w-4xl mx-auto px-4 py-8">
        {{-- Category Nav Tabs --}}
        <nav class="flex gap-2 overflow-x-auto pb-4 mb-6 border-b border-slate-800 scrollbar-none">
            @foreach($categories as $category)
                <a href="#cat-{{ $category->id }}" class="px-4 py-2 rounded-full bg-slate-900 hover:bg-amber-600 text-sm font-semibold whitespace-nowrap transition-all border border-slate-800">
                    {{ $category->name }}
                </a>
            @endforeach
        </nav>

        {{-- Categories & Items --}}
        <div class="space-y-10">
            @foreach($categories as $category)
                <section id="cat-{{ $category->id }}" class="scroll-mt-6">
                    <h2 class="text-2xl font-bold text-amber-400 mb-2 border-l-4 border-amber-500 pl-3">
                        {{ $category->name }}
                    </h2>
                    @if($category->description)
                        <p class="text-slate-400 text-sm mb-4">{{ $category->description }}</p>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($category->menuItems as $item)
                            <div class="bg-slate-900 border border-slate-800/80 rounded-xl p-4 flex justify-between gap-4 hover:border-amber-500/50 transition-all shadow-sm">
                                <div class="flex-1">
                                    <h3 class="font-bold text-lg text-white">{{ $item->name }}</h3>
                                    @if($item->description)
                                        <p class="text-slate-400 text-xs mt-1 leading-relaxed">{{ $item->description }}</p>
                                    @endif

                                    {{-- Variants if present --}}
                                    @if($item->variants->count() > 0)
                                        <div class="mt-2 flex flex-wrap gap-1">
                                            @foreach($item->variants as $variant)
                                                <span class="text-xs px-2 py-0.5 rounded bg-slate-800 text-slate-300">
                                                    {{ $variant->label }}: {{ number_format((float)$variant->price_override) }} Ks
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif

                                    <div class="mt-3">
                                        <span class="text-amber-400 font-extrabold text-lg">
                                            {{ number_format((float)$item->base_price) }} Ks
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    </main>

    <footer class="py-6 text-center text-xs text-slate-600 border-t border-slate-900 mt-12">
        Powered by <strong>{{ $restaurant->name }}</strong> · Multi-Tenant Restaurant System
    </footer>
</body>
</html>
