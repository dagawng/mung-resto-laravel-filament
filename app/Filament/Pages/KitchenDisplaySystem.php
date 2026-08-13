<?php

namespace App\Filament\Pages;

use App\Actions\Inventory\DeductInventoryForOrderAction;
use App\Enums\OrderStatus;
use App\Models\Order;

class KitchenDisplaySystem extends \Filament\Pages\Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-fire';

    protected static ?string $navigationLabel = 'Kitchen Display (KDS)';

    protected static ?string $title = 'Kitchen Display System';

    protected string $view = 'filament.pages.kitchen-display-system';

    public string $typeFilter = 'all';

    public function getOrdersProperty()
    {
        $query = Order::query()
            ->whereIn('status', [OrderStatus::Confirmed, OrderStatus::Preparing])
            ->with(['items.menuItem', 'table']);

        if ($this->typeFilter !== 'all') {
            $query->where('type', $this->typeFilter);
        }

        return $query->orderBy('created_at', 'asc')->get();
    }

    public function getStatsProperty(): array
    {
        $allOrders = Order::query()
            ->whereIn('status', [OrderStatus::Confirmed, OrderStatus::Preparing])
            ->get();

        $confirmed = $allOrders->where('status', OrderStatus::Confirmed)->count();
        $preparing = $allOrders->where('status', OrderStatus::Preparing)->count();
        $avgWait = $allOrders->count() > 0
            ? (int) round($allOrders->avg(fn ($order) => now()->diffInMinutes($order->created_at)))
            : 0;

        return [
            'confirmed' => $confirmed,
            'preparing' => $preparing,
            'avgWait' => $avgWait,
        ];
    }

    public function markPreparing(int $orderId): void
    {
        $order = Order::find($orderId);
        if ($order) {
            $order->update(['status' => OrderStatus::Preparing]);
        }
    }

    public function markReady(int $orderId, DeductInventoryForOrderAction $deductInventoryAction): void
    {
        $order = Order::find($orderId);
        if ($order) {
            $order->update(['status' => OrderStatus::Ready]);
            $deductInventoryAction->execute($order);
        }
    }
}
