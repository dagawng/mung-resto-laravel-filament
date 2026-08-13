<x-filament-panels::page>
    <div wire:poll.5s class="space-y-6">

        {{-- Top KDS Control & Metrics Bar --}}
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 md:p-6 shadow-xl flex flex-col lg:flex-row justify-between items-center gap-4">
            
            {{-- Filter Pills --}}
            <div class="flex items-center gap-2 overflow-x-auto w-full lg:w-auto pb-2 lg:pb-0">
                <button 
                    wire:click="$set('typeFilter', 'all')" 
                    class="px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition-all {{ $typeFilter === 'all' ? 'bg-amber-500 text-slate-950 shadow-lg shadow-amber-500/20' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                    All Tickets ({{ $this->orders->count() }})
                </button>
                <button 
                    wire:click="$set('typeFilter', 'dine_in')" 
                    class="px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition-all {{ $typeFilter === 'dine_in' ? 'bg-amber-500 text-slate-950 shadow-lg shadow-amber-500/20' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                    🍽️ Dine-In
                </button>
                <button 
                    wire:click="$set('typeFilter', 'takeaway')" 
                    class="px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition-all {{ $typeFilter === 'takeaway' ? 'bg-amber-500 text-slate-950 shadow-lg shadow-amber-500/20' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                    🛍️ Takeaway
                </button>
                <button 
                    wire:click="$set('typeFilter', 'delivery')" 
                    class="px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition-all {{ $typeFilter === 'delivery' ? 'bg-amber-500 text-slate-950 shadow-lg shadow-amber-500/20' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                    🛵 Delivery
                </button>
            </div>

            {{-- Metrics & Live Sync Indicator --}}
            <div class="flex items-center gap-4 w-full lg:w-auto justify-between lg:justify-end border-t lg:border-t-0 pt-3 lg:pt-0 border-slate-800">
                <div class="flex gap-3 text-xs">
                    <div class="px-3 py-1.5 rounded-lg bg-amber-500/10 border border-amber-500/30 text-amber-400 font-semibold">
                        New: <span class="font-bold text-sm ml-1">{{ $this->stats['confirmed'] }}</span>
                    </div>
                    <div class="px-3 py-1.5 rounded-lg bg-indigo-500/10 border border-indigo-500/30 text-indigo-400 font-semibold">
                        Prepping: <span class="font-bold text-sm ml-1">{{ $this->stats['preparing'] }}</span>
                    </div>
                    <div class="px-3 py-1.5 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 font-semibold">
                        Avg Wait: <span class="font-bold text-sm ml-1">{{ $this->stats['avgWait'] }}m</span>
                    </div>
                </div>

                {{-- Live Sync Pulse --}}
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-slate-950 border border-slate-800 text-[11px] text-emerald-400 font-mono">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    LIVE KDS
                </div>

                {{-- Language Switcher --}}
                <div class="flex items-center gap-1 bg-slate-950 border border-slate-800 rounded-full p-1 text-xs font-bold">
                    <a href="{{ route('lang.switch', 'en') }}" class="px-2.5 py-1 rounded-full transition-all {{ app()->getLocale() === 'en' ? 'bg-amber-500 text-slate-950 shadow' : 'text-slate-400 hover:text-white' }}">EN</a>
                    <a href="{{ route('lang.switch', 'my') }}" class="px-2.5 py-1 rounded-full transition-all {{ app()->getLocale() === 'my' ? 'bg-amber-500 text-slate-950 shadow' : 'text-slate-400 hover:text-white' }}">မြန်မာ</a>
                </div>
            </div>
        </div>

        {{-- Ticket Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @forelse($this->orders as $order)
                @php
                    $minutesElapsed = (int) now()->diffInMinutes($order->created_at);
                    $urgencyClass = match(true) {
                        $minutesElapsed >= 15 => 'border-red-500 shadow-red-950/40 ring-2 ring-red-500/50 bg-red-950/20',
                        $minutesElapsed >= 8 => 'border-amber-500 shadow-amber-950/40 bg-amber-950/20',
                        default => 'border-emerald-500/80 shadow-emerald-950/20 bg-slate-900',
                    };
                    $headerBg = match(true) {
                        $minutesElapsed >= 15 => 'bg-red-950/80 text-red-100',
                        $minutesElapsed >= 8 => 'bg-amber-950/80 text-amber-100',
                        default => 'bg-slate-800/90 text-slate-100',
                    };
                @endphp

                <div class="border-2 rounded-2xl shadow-xl flex flex-col justify-between overflow-hidden transition-all duration-300 hover:scale-[1.01] {{ $urgencyClass }}">
                    
                    <div>
                        {{-- Ticket Header --}}
                        <div class="px-4 py-3 flex items-center justify-between border-b border-slate-800 {{ $headerBg }}">
                            <div>
                                <div class="text-xl font-extrabold tracking-tight">
                                    #{{ $order->order_number }}
                                </div>
                                <div class="text-[11px] font-bold uppercase tracking-widest text-slate-300">
                                    {{ $order->type->label() }}
                                </div>
                            </div>

                            <div class="text-right">
                                <div class="font-mono text-base font-extrabold flex items-center gap-1 {{ $minutesElapsed >= 15 ? 'text-red-400 animate-pulse' : ($minutesElapsed >= 8 ? 'text-amber-400' : 'text-emerald-400') }}">
                                    @if($minutesElapsed >= 15)
                                        ⚠️
                                    @endif
                                    {{ $minutesElapsed }}m
                                </div>
                                <div class="text-[10px] text-slate-400 font-mono">
                                    {{ $order->created_at->format('H:i:s') }}
                                </div>
                            </div>
                        </div>

                        {{-- Table / Info Subheader --}}
                        <div class="px-4 py-2 bg-slate-950/60 border-b border-slate-800/60 flex justify-between text-xs text-slate-300">
                            <span>Table: <strong class="text-amber-400 font-bold">{{ $order->table?->label ?? 'Walk-in / Direct' }}</strong></span>
                            <span>Status: 
                                <strong class="uppercase font-bold {{ $order->status === \App\Enums\OrderStatus::Preparing ? 'text-indigo-400' : 'text-amber-400' }}">
                                    {{ $order->status->label() }}
                                </strong>
                            </span>
                        </div>

                        {{-- Order Items List --}}
                        <div class="p-4 space-y-3 divide-y divide-slate-800/60">
                            @foreach($order->items as $item)
                                <div class="pt-2 first:pt-0">
                                    <div class="flex items-start justify-between">
                                        <div class="text-base font-bold text-slate-100 flex items-center gap-2">
                                            <span class="px-2 py-0.5 rounded-lg bg-amber-500 text-slate-950 font-black text-sm">
                                                {{ $item->quantity }}x
                                            </span>
                                            {{ $item->menuItem?->name ?? 'Menu Item' }}
                                        </div>
                                    </div>

                                    @if($item->special_instructions)
                                        <div class="mt-1 text-xs font-semibold px-2 py-1 rounded bg-red-950/80 text-red-300 border border-red-800/60">
                                            🚨 {{ $item->special_instructions }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        {{-- Ticket Note --}}
                        @if($order->notes)
                            <div class="mx-4 mb-3 p-2.5 rounded-xl bg-amber-950/60 border border-amber-800/40 text-amber-200 text-xs font-medium">
                                📝 <strong>Kitchen Note:</strong> {{ $order->notes }}
                            </div>
                        @endif
                    </div>

                    {{-- High-Contrast Touch Bump Action Footer --}}
                    <div class="p-3 bg-slate-950 border-t border-slate-800">
                        @if($order->status === \App\Enums\OrderStatus::Confirmed)
                            <button 
                                wire:click="markPreparing({{ $order->id }})" 
                                class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-500 hover:to-blue-500 text-white font-extrabold text-sm uppercase tracking-wider shadow-lg shadow-indigo-600/30 transition-all flex items-center justify-center gap-2 active:scale-95">
                                🔥 Start Cooking
                            </button>
                        @elseif($order->status === \App\Enums\OrderStatus::Preparing)
                            <button 
                                wire:click="markReady({{ $order->id }})" 
                                class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-400 hover:to-green-500 text-slate-950 font-black text-sm uppercase tracking-wider shadow-lg shadow-emerald-500/30 transition-all flex items-center justify-center gap-2 active:scale-95">
                                ✅ Mark Ready & Bump
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 px-4 bg-slate-900 border border-slate-800 rounded-3xl text-center shadow-2xl">
                    <div class="inline-flex p-4 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 mb-4">
                        <x-heroicon-o-fire class="w-12 h-12" />
                    </div>
                    <h3 class="text-2xl font-black text-white">Kitchen Queue Clear</h3>
                    <p class="text-slate-400 text-sm mt-2 max-w-md mx-auto">
                        All orders are cooked, bumped, and ready for serving. New orders will appear here automatically.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</x-filament-panels::page>
