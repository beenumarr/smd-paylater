<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\School;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Pagination\LengthAwarePaginator;

class ReportController extends Controller
{
    private array $defaultReportFields = [
        'order_id',
        'order_date',
        'teacher_name',
        'teacher_staff_id',
        'school_name',
        'product_name',
        'amount',
        'status',
    ];

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $user = $request->user();
            if (!$user || !data_get($user, 'is_admin')) {
                abort(403);
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        // Get filter inputs
        $dateFrom = $request->input('date_from') ? Carbon::parse($request->input('date_from')) : Carbon::now()->subMonths(3);
        $dateTo = $request->input('date_to') ? Carbon::parse($request->input('date_to'))->endOfDay() : Carbon::now()->endOfDay();
        $schoolId = $request->input('school_id');
        $status = $request->input('status'); // 'paid', 'unpaid', 'all'
        $reportFields = $this->availableReportFields();
        $selectedReportFields = $this->sanitizeSelectedFields($request->input('fields'), array_keys($reportFields));

        // Load order dataset and filter in-memory (teacher is sourced from JSON file)
        $allOrders = Order::whereBetween('created_at', [$dateFrom, $dateTo])
            ->with('items.product', 'payments')
            ->orderByDesc('created_at')
            ->get()
            ->filter(function ($order) use ($schoolId, $status) {
                if ($schoolId && $schoolId !== '') {
                    if ((int) ($order->teacher?->school_id ?? 0) !== (int) $schoolId) {
                        return false;
                    }
                }

                if ($status && $status !== 'all') {
                    return $order->status === $status;
                }

                return true;
            })
            ->values();

        $orders = $this->paginateCollection($allOrders, 20);

        // Calculate summary stats from all matching orders
        $totalOrders = $allOrders->count();
        $paidOrders = $allOrders->filter(fn($o) => $o->status === 'paid')->count();
        $unpaidOrders = $allOrders->filter(fn($o) => $o->status === 'unpaid')->count();
        $totalRevenue = $allOrders->filter(fn($o) => $o->status === 'paid')->sum('total_amount');
        $totalOutstanding = $allOrders->filter(fn($o) => $o->status === 'unpaid')->sum('total_amount');

        // Group orders by school for detailed analysis
        $ordersBySchool = $allOrders->groupBy(function ($order) {
            return optional($order->teacher)->school?->name ?? 'No School';
        })->map(function ($orders) {
            return [
                'orders' => $orders,
                'total' => $orders->sum('total_amount'),
                'paid' => $orders->filter(fn($o) => $o->status === 'paid')->sum('total_amount'),
                'unpaid' => $orders->filter(fn($o) => $o->status === 'unpaid')->sum('total_amount'),
                'count' => $orders->count(),
            ];
        })->sortKeys();

        // Group orders by school and teacher for summary
        $paymentsBySchool = $allOrders->groupBy(function ($order) {
            return optional($order->teacher)->school?->name ?? 'No School';
        })->map(function ($orders) {
            return [
                'count' => $orders->count(),
                'total' => $orders->sum('total_amount'),
            ];
        })->sortKeys();

        // Get filter dropdowns
        $schools = School::orderBy('name')->get();

        // Handle PDF export
        if ($request->input('export') === 'pdf') {
            return $this->exportPdf(
                $allOrders,
                $dateFrom,
                $dateTo,
                $selectedReportFields,
                $reportFields
            );
        }

        return view('admin.reports.index', compact(
            'orders', 'schools',
            'totalOrders', 'paidOrders', 'unpaidOrders', 'totalRevenue', 'totalOutstanding',
            'paymentsBySchool', 'ordersBySchool',
            'dateFrom', 'dateTo', 'schoolId', 'status',
            'reportFields', 'selectedReportFields'
        ));
    }

    private function exportPdf($allOrders, $dateFrom, $dateTo, array $selectedReportFields, array $reportFields)
    {
        $filename = 'orders-report-' . now()->format('Y-m-d-His') . '.pdf';
        $currency = (string) config('app.currency_symbol', '₦');

        $rows = $allOrders->map(function ($order) use ($currency) {
            $productName = $order->items?->first()?->product?->name
                ?? $order->product?->name
                ?? 'N/A';

            return [
                'order_id' => 'ID' . str_pad($order->created_at->format('Y'), 4, '0', STR_PAD_LEFT) . str_pad($order->id, 5, '0', STR_PAD_LEFT),
                'order_date' => $order->created_at ? $order->created_at->format('Y-m-d H:i') : '—',
                'teacher_name' => $order->teacher?->name ?? '—',
                'teacher_staff_id' => $order->teacher?->staff_id ?? '—',
                'school_name' => $order->teacher?->school?->name ?? '—',
                'product_name' => $productName,
                'amount' => $currency . number_format($order->total_amount, 0),
                'status' => ucfirst($order->status ?? '—'),
            ];
        })->values();

        $summary = [
            'total_orders' => $allOrders->count(),
            'paid_orders' => $allOrders->filter(fn($o) => $o->status === 'paid')->count(),
            'unpaid_orders' => $allOrders->filter(fn($o) => $o->status === 'unpaid')->count(),
            'total_revenue' => $currency . number_format($allOrders->filter(fn($o) => $o->status === 'paid')->sum('total_amount'), 0),
            'outstanding' => $currency . number_format($allOrders->filter(fn($o) => $o->status === 'unpaid')->sum('total_amount'), 0),
        ];

        $html = view('admin.reports.pdf', [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'generatedAt' => now(),
            'selectedReportFields' => $selectedReportFields,
            'reportFields' => $reportFields,
            'rows' => $rows,
            'summary' => $summary,
        ])->render();

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('a4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    private function availableReportFields(): array
    {
        return [
            'order_id' => 'Order ID',
            'order_date' => 'Order Date',
            'teacher_name' => 'Teacher Name',
            'teacher_staff_id' => 'Teacher ID',
            'school_name' => 'School',
            'product_name' => 'Product',
            'amount' => 'Amount',
            'status' => 'Status',
        ];
    }

    private function sanitizeSelectedFields($requestedFields, array $allowedKeys): array
    {
        $requested = collect($requestedFields ?? [])
            ->filter(fn($field) => in_array($field, $allowedKeys, true))
            ->unique()
            ->values()
            ->all();

        if (count($requested) === 0) {
            return $this->defaultReportFields;
        }

        return $requested;
    }

    private function paginateCollection($items, int $perPage = 20): LengthAwarePaginator
    {
        $page = LengthAwarePaginator::resolveCurrentPage();
        $items = collect($items);

        return new LengthAwarePaginator(
            $items->slice(($page - 1) * $perPage, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );
    }
}
