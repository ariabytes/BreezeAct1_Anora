<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Booking;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $payments = Payment::with('booking.customer')
            ->when($search, function ($query, $search) {
                return $query->where('payment_method', 'like', "%$search%")
                    ->orWhere('status', 'like', "%$search%")
                    ->orWhereHas('booking.customer', function ($q) use ($search) {
                        $q->where('first_name', 'like', "%$search%")
                            ->orWhere('last_name', 'like', "%$search%");
                    });
            })->get();

        return view('payments.index', compact('payments', 'search'));
    }

    public function store(Request $request)
    {
        Payment::create([
            'booking_id'     => $request->booking_id,
            'amount_paid'    => $request->amount_paid,
            'payment_method' => $request->payment_method,
            'payment_date'   => $request->payment_date,
            'status'         => $request->status,
        ]);
        return redirect('/payments');
    }

    public function edit($id)
    {
        $payment = Payment::findOrFail($id);
        $bookings = Booking::all();
        return view('payments.edit', compact('payment', 'bookings'));
    }

    public function update(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);
        $payment->update([
            'booking_id'     => $request->booking_id,
            'amount_paid'    => $request->amount_paid,
            'payment_method' => $request->payment_method,
            'payment_date'   => $request->payment_date,
            'status'         => $request->status,
        ]);
        return redirect('/payments');
    }

    public function destroy($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->delete();
        return redirect('/payments');
    }
}
