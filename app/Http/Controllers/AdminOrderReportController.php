<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminOrderReportController extends Controller
{
    private function resolvePeriod(Request $request): array
    {
        $period = $request->input('period', 'monthly');

        $request->validate([
             'period' => 'nullable|in:daily,weekly,monthly,yearly,custom',
            'date' => 'nullable|date_format:Y-m-d',
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
            'start_date' => 'required_if:period,custom|nullable|date_format:Y-m-d',
            'end_date' => 'required_if:period,custom|nullable|date_format:Y-m-d|after_or_equal:start_date',
        ]);

        $now = now();

        switch ($period) {

            case 'daily':
                $date = Carbon::parse(
                    $request->input('date', $now->toDateString())
                );

                $start = $date->copy()->startOfDay();
                $end = $date->copy()->endOfDay();
                break;

            case 'weekly':
                $date = Carbon::parse(
                    $request->input('date', $now->toDateString())
                );

                $start = $date->copy()->startOfWeek(Carbon::MONDAY);
                $end = $date->copy()->endOfWeek(Carbon::SUNDAY);
                break;

            case 'monthly':
                $month = (int) $request->input('month', $now->month);
                $year = (int) $request->input('year', $now->year);

                $start = Carbon::createFromDate($year, $month, 1)->startOfMonth();
                $end = $start->copy()->endOfMonth();
                break;

            case 'yearly':
                $year = (int) $request->input('year', $now->year);

                $start = Carbon::createFromDate($year, 1, 1)->startOfYear();
                $end = $start->copy()->endOfYear();
                break;

            case 'custom':
                $start = Carbon::parse($request->input('start_date'))->startOfDay();
                $end = Carbon::parse($request->input('end_date'))->endOfDay();
                break;

            default:
                abort(400, 'Invalid report period.');
        }

        return [
            'period' => $period,
            'start' => $start,
            'end' => $end,
        ];
    }

   private function buildReport(Request $request): array
{
    $range = $this->resolvePeriod($request);

    $start = $range['start'];
    $end = $range['end'];

    // Base Orders Query
    $ordersQuery = Order::whereBetween('created_at', [$start, $end]);

    // Total Orders
    $totalOrders = (clone $ordersQuery)->count();

    // Total Sales (excluding cancelled orders)
    $totalSales = (clone $ordersQuery)
        ->whereRaw('LOWER(status) != ?', ['cancelled'])
        ->sum('total');

    // Order Status Summary
    $statusCounts = (clone $ordersQuery)
        ->selectRaw('LOWER(status) as order_status, COUNT(*) as total')
        ->groupBy('order_status')
        ->pluck('total', 'order_status');

    // Sold Products
    $soldProducts = DB::table('order_items as oi')
        ->join('orders as o', 'o.id', '=', 'oi.order_id')
        ->whereBetween('o.created_at', [$start, $end])
        ->whereRaw('LOWER(o.status) != ?', ['cancelled'])
        ->sum('oi.quantity');

    // Product-wise Sales
    $productSales = DB::table('order_items as oi')
        ->join('orders as o', 'o.id', '=', 'oi.order_id')
        ->join('products as p', 'p.id', '=', 'oi.product_id')
        ->whereBetween('o.created_at', [$start, $end])
        ->whereRaw('LOWER(o.status) != ?', ['cancelled'])
        ->select(
            'p.id',
            'p.name',
            DB::raw('SUM(oi.quantity) as sold_quantity'),
            DB::raw('SUM(oi.subtotal) as sales_total')
        )
        ->groupBy('p.id', 'p.name')
        ->orderByDesc('sold_quantity')
        ->get();

    // Order Details
    $orderDetails = Order::with('items.product')
        ->whereBetween('created_at', [$start, $end])
        ->latest()
        ->get()
        ->map(function ($order) {
            return [
                'order_id' => $order->id,
                'customer_name' => $order->customer_name,
                'phone' => $order->phone,
                'order_date' => $order->created_at->format('d M Y h:i A'),
                'amount' => $order->total,
                'status' => $order->status,
                'products' => $order->items->map(function ($item) {
                    return [
                        'product_name' => $item->product->name ?? 'Deleted Product',
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'subtotal' => $item->subtotal,
                    ];
                }),
            ];
        });

    return [
        'period' => $range['period'],
        'startDate' => $start->toDateString(),
        'endDate' => $end->toDateString(),

        'totalOrders' => $totalOrders,
        'totalSales' => $totalSales,

        'pendingOrders' => (int) $statusCounts->get('pending', 0),
        'processingOrders' => (int) $statusCounts->get('processing', 0),
        'shippedOrders' => (int) $statusCounts->get('shipped', 0),
        'completedOrders' => (int) $statusCounts->get('completed', 0),
        'cancelledOrders' => (int) $statusCounts->get('cancelled', 0),

        'soldProducts' => (int) $soldProducts,
        'productSales' => $productSales,
        'orders' => $orderDetails,

        'hasSales' => $soldProducts > 0,
    ];
}
public function index(Request $request)
{
    $report = $this->buildReport($request);

    return view('admin.order-reports', $report);
}
public function exportCsv(Request $request)
{
    $range = $this->resolvePeriod($request);

    $orders = Order::with('items.product')
        ->whereBetween('created_at', [
            $range['start'],
            $range['end']
        ])
        ->latest()
        ->get();

    $fileName = 'comfort-order-report-' .
        $range['start']->format('Y-m-d') . '-to-' .
        $range['end']->format('Y-m-d') . '.csv';

    return response()->streamDownload(function () use ($orders) {

        $handle = fopen('php://output', 'w');

        // UTF-8 BOM for Excel compatibility
        fwrite($handle, "\xEF\xBB\xBF");

        fputcsv($handle, [
            'Order ID',
            'Customer Name',
            'Phone',
            'Order Date (Bangladesh Time)',
            'Product Name',
            'Quantity',
            'Unit Price',
            'Subtotal',
            'Order Total',
            'Status',
        ]);

        foreach ($orders as $order) {

            // Convert order date to Bangladesh Time
            $orderDate = $order->created_at
                ? $order->created_at->timezone('Asia/Dhaka')->format('d-m-Y h:i A')
                : '';

            if ($order->items->isEmpty()) {

                fputcsv($handle, [
                    $order->id,
                    $order->customer_name,
                    $order->phone,
                    $orderDate,
                    'No Product',
                    0,
                    0,
                    0,
                    $order->total,
                    $order->status,
                ]);

                continue;
            }

            foreach ($order->items as $item) {

                fputcsv($handle, [
                    $order->id,
                    $order->customer_name,
                    $order->phone,
                    $orderDate,
                    $item->product->name ?? 'Deleted Product',
                    $item->quantity,
                    $item->unit_price,
                    $item->subtotal,
                    $order->total,
                    $order->status,
                ]);
            }
        }

        fclose($handle);

    }, $fileName, [
        'Content-Type' => 'text/csv; charset=UTF-8',
    ]);
}
public function print(Request $request)
{
    $report = $this->buildReport($request);

    $range = $this->resolvePeriod($request);

    $orders = Order::with('items.product')
        ->whereBetween('created_at', [
            $range['start'],
            $range['end']
        ])
        ->latest()
        ->get();

    $report['orders'] = $orders;

    $report['start'] = $range['start'];
    $report['end'] = $range['end'];

    return view('admin.order-reports-print', $report);
}
}
