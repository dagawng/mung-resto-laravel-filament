<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #{{ $order->order_number }} — Tracking</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Outfit', sans-serif; }</style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-2xl">
        <div class="text-center pb-6 border-b border-slate-800">
            <span class="text-xs font-bold px-3 py-1 rounded-full bg-amber-500/10 text-amber-400 border border-amber-500/20 uppercase tracking-wide">
                {{ $order->type->label() }}
            </span>
            <h1 class="text-2xl font-extrabold text-white mt-3">Order #{{ $order->order_number }}</h1>
            <p class="text-slate-400 text-xs mt-1">{{ $restaurant->name }}</p>
        </div>

        {{-- Status Tracker Progress Bar --}}
        <div class="py-6 border-b border-slate-800">
            @php
                $statusOrder = ['pending' => 1, 'confirmed' => 2, 'preparing' => 3, 'ready' => 4, 'completed' => 5];
                $currentStep = $statusOrder[$order->status->value] ?? 1;
            @endphp
            <div class="flex items-center justify-between text-xs font-semibold text-slate-400 mb-2">
                <span class="{{ $currentStep >= 1 ? 'text-amber-400' : '' }}">Received</span>
                <span class="{{ $currentStep >= 3 ? 'text-amber-400' : '' }}">Preparing</span>
                <span class="{{ $currentStep >= 4 ? 'text-amber-400' : '' }}">Ready</span>
                <span class="{{ $currentStep >= 5 ? 'text-emerald-400' : '' }}">Served</span>
            </div>
            <div class="w-full bg-slate-800 h-2.5 rounded-full overflow-hidden">
                <div class="bg-gradient-to-r from-amber-500 to-orange-500 h-2.5 transition-all duration-500" style="width: {{ ($currentStep / 5) * 100 }}%"></div>
            </div>
        </div>

        {{-- Order Items Summary --}}
        <div class="py-4 space-y-2">
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Order Items</h3>
            @foreach($order->items as $item)
                <div class="flex justify-between text-sm py-1 border-b border-slate-800/50">
                    <span class="text-slate-200"><strong>{{ $item->quantity }}x</strong> {{ $item->menuItem?->name ?? 'Item' }}</span>
                    <span class="font-mono text-slate-400">{{ number_format((float)$item->subtotal) }} Ks</span>
                </div>
            @endforeach
        </div>

        {{-- Total --}}
        <div class="pt-4 flex justify-between items-center text-lg font-bold border-t border-slate-800">
            <span>Total Paid</span>
            <span class="text-amber-400 font-mono">{{ number_format((float)$order->total) }} Ks</span>
        </div>
    </div>
</body>
</html>
