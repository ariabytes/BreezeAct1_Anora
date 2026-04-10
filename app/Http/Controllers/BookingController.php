<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Customer;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $bookings = Booking::with(['customer', 'room'])
            ->when($search, function ($query, $search) {
                return $query->whereHas('customer', function ($q) use ($search) {
                    $q->where('first_name', 'like', "%$search%")
                        ->orWhere('last_name', 'like', "%$search%");
                })->orWhereHas('room', function ($q) use ($search) {
                    $q->where('room_num', 'like', "%$search%");
                })->orWhere('status', 'like', "%$search%");
            })->get();

        return view('bookings.index', compact('bookings', 'search'));
    }

    public function create()
    {
        $rooms = Room::where('status', 'available')->get();
        return view('bookings.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        // Create the customer first
        $customer = Customer::create([
            'first_name'  => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name'   => $request->last_name,
            'email'       => $request->email,
            'phone'       => $request->phone,
            'address'     => $request->address,
        ]);

        // Compute total then create the booking
        $room = Room::findOrFail($request->room_id);
        $nights = Carbon::parse($request->check_in)
            ->diffInDays($request->check_out);

        Booking::create([
            'customer_id'  => $customer->id,
            'room_id'      => $request->room_id,
            'check_in'     => $request->check_in,
            'check_out'    => $request->check_out,
            'total_amount' => $room->price * $nights,
            'status'       => 'pending',
        ]);

        return redirect('/bookings');
    }

    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        $rooms = Room::all();
        $customers = Customer::all();
        return view('bookings.edit', compact('booking', 'rooms', 'customers'));
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update([
            'customer_id' => $request->customer_id,
            'room_id'     => $request->room_id,
            'check_in'    => $request->check_in,
            'check_out'   => $request->check_out,
            'status'      => $request->status,
        ]);
        return redirect('/bookings');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();
        return redirect('/bookings');
    }
}
