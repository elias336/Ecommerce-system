<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PaymentRequest;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Models\Shipment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['product', 'user'])->paginate(10);
        return view('admin.payments.index', compact('payments'));
    }

    public function create()
    {
        $products = Product::all();
        $users = User::all();
        return view('admin.payments.create', compact('products', 'users'));
    }

    public function store(PaymentRequest $request)
    {
        $data = $request->validated();
        $data['total'] = $data['price'] * $data['amount'];

        $payment = Payment::create($data);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment added successfully.');
    }

    public function show(Payment $payment)
    {
        return view('admin.payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        if ($payment->status === 'completed') { // 🔒 lock completed payments
            return redirect()->route('admin.payments.index')
                ->with('error', 'Completed payments cannot be edited.');
        }

        $products = Product::all();
        $users = User::all();
        return view('admin.payments.edit', compact('payment', 'products', 'users'));
    }

    public function update(Request $request, Payment $payment)
    {
        if ($payment->status === 'completed') {
            return back()->with('error', 'This payment is already completed and cannot be modified.');
        }

        // Status-only update
        if ($request->has('status') && !$request->has('price') && !$request->has('amount')) {
            $request->validate([
                'status' => 'required|in:pending,completed,failed,cancelled',
            ]);

            $payment->update(['status' => $request->status]);

            // 🔹 STEP 2: Sync payment → shipment
            if ($request->status === 'completed') {
                Shipment::firstOrCreate(
                    ['payment_id' => $payment->id],
                    [
                        'user_id' => $payment->user_id,
                        'shipment_address' => $payment->shipment_address,
                        'status' => 'pending',
                        'order_number' => 'ORD-' . strtoupper(uniqid()),
                        'amount' => $payment->amount,
                    ]
                );
            }

            return back()->with('success', 'Payment status updated successfully.');
        }

        // Full update
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'price' => 'required|numeric|min:0',
            'amount' => 'required|integer|min:1',
            'status' => 'required|in:pending,completed,failed,cancelled',
            'transaction_id' => 'nullable|string',
            'shipment_address' => 'nullable|string',
            'payment_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['total'] = $validated['price'] * $validated['amount'];
        $payment->update($validated);

        // Sync shipment if status updated to completed
        if ($validated['status'] === 'completed') {
            Shipment::firstOrCreate(
                ['payment_id' => $payment->id],
                [
                    'user_id' => $payment->user_id,
                    'shipment_address' => $payment->shipment_address,
                    'status' => 'pending',
                    'order_number' => 'ORD-' . strtoupper(uniqid()),
                    'amount' => $payment->amount,
                ]
            );
        }

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        if ($payment->status === 'completed') {
            return redirect()->route('admin.payments.index')
                ->with('error', 'Completed payments cannot be deleted.');
        }

        $payment->delete();

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment deleted successfully.');
    }
}
