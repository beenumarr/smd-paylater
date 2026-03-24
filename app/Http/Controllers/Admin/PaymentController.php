<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function __construct()
    {
        // Auth check handled by middleware in routes
    }

    public function index()
    {
        $unpaidOrders = Order::where('status', 'unpaid')
            ->with('teacher.school', 'items.product', 'payments')
            ->latest()
            ->get();
        $paidOrders = Order::where('status', 'paid')
            ->with('teacher.school', 'items.product', 'payments')
            ->latest()
            ->paginate(20);
        return view('admin.payments.index', compact('unpaidOrders', 'paidOrders'));
    }

    public function create()
    {
        $orders = Order::where('status', 'unpaid')->with('teacher.school', 'items.product')->orderBy('created_at')->get();
        return view('admin.payments.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:0',
            'method' => 'nullable|string|max:100',
        ]);

        $order = Order::lockForUpdate()->find($data['order_id']);
        if (!$order) {
            return back()->withErrors(['order_id' => 'Order not found'])->withInput();
        }

        DB::beginTransaction();
        try {
            $payment = Payment::create([
                'order_id' => $order->id,
                'amount' => $data['amount'],
                'method' => $data['method'] ?? 'school_salary',
                'status' => 'succeeded',
                'transaction_id' => 'MANUAL-'.time(),
            ]);

            // Mark order as paid if amount >= total
            if ((float)$payment->amount >= (float)$order->total_amount) {
                $order->status = 'paid';
                $order->save();
            }

            DB::commit();
            return redirect()->route('admin.payments.show', $payment)->with('success', 'Payment recorded and order marked as paid.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show(Payment $payment)
    {
        $payment->load('order.teacher.school', 'order.product');
        return view('admin.payments.show', compact('payment'));
    }

    public function markAsPaid(Order $order)
    {
        // AJAX endpoint: quickly mark an unpaid order as paid
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        if ($order->status === 'paid') {
            return response()->json(['success' => false, 'message' => 'Order already paid'], 400);
        }

        DB::beginTransaction();
        try {
            // Create a payment record with zero transaction ID (placeholder)
            Payment::create([
                'order_id' => $order->id,
                'amount' => $order->total_amount,
                'method' => 'school_salary_quick_mark',
                'status' => 'succeeded',
                'transaction_id' => 'QUICK-MARK-'.time(),
                'proof_description' => 'Marked as paid by admin without detailed proof (school confirmed via salary)',
            ]);

            // Mark order as paid
            $order->status = 'paid';
            $order->save();

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Order marked as paid',
                'order' => $order->toArray()
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy(Payment $payment)
    {
        // If deleting a succeeded payment, revert order to unpaid
        if ($payment->status === 'succeeded') {
            $order = $payment->order;
            if ($order) {
                $order->status = 'unpaid';
                $order->save();
            }
        }
        $payment->delete();
        return redirect()->route('admin.payments.index')->with('success', 'Payment removed.');
    }
}
