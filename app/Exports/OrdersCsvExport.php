<?php

namespace App\Exports;

use App\Models\Order;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrdersCsvExport
{
    public function download(): StreamedResponse
    {
        $filename = 'quickman-orders-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                __('exports.orders.order_number'),
                __('exports.orders.customer'),
                __('exports.orders.email'),
                __('exports.orders.zone'),
                __('exports.orders.delivery_type'),
                __('exports.orders.status'),
                __('exports.orders.payment'),
                __('exports.orders.total', ['currency' => __('common.currency_symbol')]),
                __('exports.orders.placed_at'),
            ]);

            Order::query()->with(['user', 'deliveryZone'])->latest()->chunk(200, function ($orders) use ($handle): void {
                foreach ($orders as $order) {
                    fputcsv($handle, [
                        $order->order_number,
                        $order->user?->name,
                        $order->user?->email,
                        $order->deliveryZone?->displayName(),
                        $order->delivery_type?->label(),
                        $order->status?->label(),
                        $order->payment_status?->label(),
                        number_format((float) $order->total, 2, '.', ''),
                        $order->created_at?->toDateTimeString(),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
