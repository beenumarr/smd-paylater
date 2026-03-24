<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Support\TeacherJsonStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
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

    public function index()
    {
        $orders = Order::with('teacher')->latest()->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        $teachers = TeacherJsonStore::all();
        $products = Product::orderBy('name')->get();
        return view('admin.orders.create', compact('teachers', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'teacher_id' => 'required|integer',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        if (!TeacherJsonStore::find((int) $data['teacher_id'])) {
            return back()->withInput()->withErrors(['teacher_id' => 'Selected teacher was not found in JSON store.']);
        }

        $user = $request->user();

        DB::beginTransaction();
        try {
            $total = 0;
            foreach ($data['items'] as $it) {
                $product = Product::lockForUpdate()->find($it['product_id']);
                if (!$product) {
                    throw new \Exception('Product not found');
                }
                if ($product->stock < $it['quantity']) {
                    throw new \Exception("Insufficient stock for {$product->name}");
                }
                $line = (float) $product->price * (int) $it['quantity'];
                $total += $line;
            }

            $order = Order::create([
                'teacher_id' => $data['teacher_id'],
                'user_id' => $user->id,
                'total_amount' => $total,
                'status' => 'unpaid',
            ]);

            foreach ($data['items'] as $it) {
                $product = Product::lockForUpdate()->find($it['product_id']);
                $qty = (int) $it['quantity'];
                $unit = $product->price;
                $lineTotal = $unit * $qty;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $unit,
                    'line_total' => $lineTotal,
                ]);

                // reduce stock
                $product->decrement('stock', $qty);
            }

            DB::commit();
            return redirect()->route('admin.orders.show', $order)->with('success', 'Order created successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show(Order $order)
    {
        $order->load('items.product', 'teacher', 'user');
        return view('admin.orders.show', compact('order'));
    }

    public function receipt(Order $order)
    {
        $order->load('items.product', 'teacher', 'user');
        return view('admin.orders.receipt', compact('order'));
    }

    public function destroy(Order $order)
    {
        // Prevent deletion of paid orders
        if ($order->status === 'paid') {
            return redirect()->back()->withErrors(['error' => 'Cannot delete a paid order.']);
        }

        // restore stock
        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $p = Product::find($item->product_id);
                if ($p) { $p->increment('stock', $item->quantity); }
            }
            $order->delete();
        });

        return redirect()->route('admin.orders.index')->with('success', 'Order deleted.');
    }

    public function searchProducts(Request $request)
    {
        $query = $request->input('q', '');
        $currency = (string) config('app.currency_symbol', '₦');
        $products = Product::where('name', 'ilike', "%{$query}%")
            ->orWhere('sku', 'ilike', "%{$query}%")
            ->limit(20)
            ->get(['id', 'name', 'sku', 'price', 'stock']);

        return response()->json([
            'success' => true,
            'data' => $products->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'sku' => $p->sku,
                    'price' => (float) $p->price,
                    'stock' => $p->stock,
                    'display' => "{$p->name}" . ($p->sku ? " ({$p->sku})" : '') . " - {$currency}" . number_format($p->price, 0),
                ];
            }),
        ]);
    }
}
