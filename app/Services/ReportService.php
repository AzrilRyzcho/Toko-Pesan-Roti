<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;

class ReportService
{
    // periode => [jumlah titik grafik, jam per titik]
    public const PERIODS = [
        'harian' => [8, 3],
        'mingguan' => [7, 24],
        'bulanan' => [4, 168],
    ];

    public function summary(string $period): array
    {
        [$count, $hours] = self::PERIODS[$period];
        $end = today()->addDay();
        $start = $end->copy()->subHours($count * $hours);
        $previousStart = $start->copy()->subHours($count * $hours);

        $orders = Order::sold()->where('created_at', '>=', $start)->where('created_at', '<', $end)->get(['total_amount', 'created_at']);
        $previous = Order::sold()->where('created_at', '>=', $previousStart)->where('created_at', '<', $start)->get(['total_amount']);

        $labels = [];
        $values = array_fill(0, $count, 0.0);
        for ($i = 0; $i < $count; $i++) {
            $labels[] = $start->copy()->addHours($i * $hours)->locale('id')->isoFormat(match ($period) {
                'harian' => 'HH:mm',
                'mingguan' => 'ddd D/M',
                'bulanan' => '[Mulai] D MMM',
            });
        }
        foreach ($orders as $order) {
            $values[(int) floor($start->diffInHours($order->created_at) / $hours)] += (float) $order->total_amount;
        }

        $revenue = (float) $orders->sum('total_amount');
        $previousRevenue = (float) $previous->sum('total_amount');
        $average = $orders->count() ? $revenue / $orders->count() : 0;
        $previousAverage = $previous->count() ? $previousRevenue / $previous->count() : 0;

        return [
            'labels' => $labels,
            'values' => $values,
            'revenue' => $revenue,
            'revenueChange' => $this->change($revenue, $previousRevenue),
            'orders' => $orders->count(),
            'ordersChange' => $this->change($orders->count(), $previous->count()),
            'average' => $average,
            'averageChange' => $this->change($average, $previousAverage),
            'topProducts' => OrderItem::with('product.category')
                ->whereHas('order', fn ($q) => $q->sold()->where('created_at', '>=', $start)->where('created_at', '<', $end))
                ->selectRaw('product_id, product_name, SUM(quantity) as sold, SUM(quantity * price) as revenue')
                ->groupBy('product_id', 'product_name')
                ->orderByDesc('sold')
                ->take(5)
                ->get(),
        ];
    }

    // null = belum ada data periode sebelumnya untuk dibandingkan
    private function change(float $current, float $previous): ?float
    {
        return $previous > 0 ? round(($current - $previous) / $previous * 100, 1) : null;
    }
}
