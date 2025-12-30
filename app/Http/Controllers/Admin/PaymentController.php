<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PaymentRequest;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;

class PaymentController extends Controller
{
    // List all payments with pagination
    public function index()
    {
        $payments = Payment::with(['product', 'user'])->paginate(10);
        return view('admin.payments.index', compact('payments'));
    }

    // Show form to create a new payment
    public function create()
    {
        $products = Product::all();
        $users    = User::all();
        return view('admin.payments.create', compact('products', 'users'));
    }

    // Store new payment
    public function store(PaymentRequest $request)
    {
        $data = $request->validated();
        // Calculate total before saving
        $data['total'] = $data['price'] * $data['amount'];

        Payment::create($data);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment added successfully.');
    }

    // Show a single payment
    public function show(Payment $payment)
    {
        return view('admin.payments.show', compact('payment'));
    }

    // Show form to edit a payment
    public function edit(Payment $payment)
    {
        $products = Product::all();
        $users    = User::all();
        return view('admin.payments.edit', compact('payment', 'products', 'users'));
    }

    // Update payment
    public function update(PaymentRequest $request, Payment $payment)
    {
        $data = $request->validated();
        // Recalculate total on update
        $data['total'] = $data['price'] * $data['amount'];

        $payment->update($data);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment updated successfully.');
    }

    // Delete payment
    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment deleted successfully.');
    }
}
