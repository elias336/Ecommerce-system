<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Payment;
use App\Models\Shipment;
use Illuminate\Support\Str;

class ShipmentController extends Controller
{
    public function index()
    {
        $shipments = Shipment::with(['user', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.shipments.index', compact('shipments'));
    }

    public function create()
    {
        $users = User::select('id', 'name', 'email')->get();
        $payments = Payment::select('id', 'status')->get();

        return view('admin.shipments.create', compact('users', 'payments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'payment_id' => 'nullable|exists:payments,id',
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'shipment_address' => 'required|string',
            'payment_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $shipment = new Shipment();
        $shipment->user_id = $request->user_id;
        $shipment->payment_id = $request->payment_id;
        $shipment->name = $request->name;
        $shipment->amount = $request->amount;
        $shipment->shipment_address = $request->shipment_address;
        $shipment->status = $request->status;

        if ($request->hasFile('payment_image')) {
            $file = $request->file('payment_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/payments'), $filename);
            $shipment->payment_image = $filename;
        }

        $shipment->order_number = Str::upper('ORD-' . Str::random(8));
        $shipment->save();

        return redirect()->route('admin.shipments.index')->with('success', 'Shipment created successfully.');
    }

    public function show(Shipment $shipment)
    {
        return view('admin.shipments.show', compact('shipment'));
    }

    public function edit(Shipment $shipment)
    {
        $users = User::select('id', 'full_name', 'email')->get();
        $payments = Payment::select('id', 'status')->get();

        return view('admin.shipments.edit', compact('shipment', 'users', 'payments'));
    }

    public function update(Request $request, Shipment $shipment)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'payment_id' => 'nullable|exists:payments,id',
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'shipment_address' => 'required|string',
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'cancellation_reason' => 'nullable|string',
        ]);

        $shipment->update($request->only(
            'user_id',
            'payment_id',
            'name',
            'amount',
            'shipment_address',
            'status',
            'cancellation_reason'
        ));

        // 🔹 STEP 3: Sync shipment → payment
        if ($shipment->payment_id) {
            $payment = Payment::find($shipment->payment_id);
            if ($payment) {
                if ($shipment->status === 'delivered') {
                    $payment->update(['status' => 'completed']); // or 'completed'
                } elseif ($shipment->status === 'cancelled') {
                    $payment->update(['status' => 'cancelled']);
                }
            }
        }

        return redirect()->route('admin.shipments.index')->with('success', 'Shipment updated successfully.');
    }

    public function destroy(Shipment $shipment)
    {
        $shipment->delete();
        return redirect()->route('admin.shipments.index')->with('success', 'Shipment deleted successfully.');
    }
}
