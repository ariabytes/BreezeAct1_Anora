<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $rooms = Room::when($search, function ($query, $search) {
            return $query->where('room_num', 'like', "%$search%")
                ->orWhere('room_type', 'like', "%$search%")
                ->orWhere('status', 'like', "%$search%");
        })->get();

        return view('rooms.index', compact('rooms', 'search'));
    }

    public function store(Request $request)
    {
        Room::create([
            'room_num'    => $request->room_num,
            'room_type'   => $request->room_type,
            'description' => $request->description,
            'price'       => $request->price,
            'status'      => $request->status,
        ]);
        return redirect('/rooms');
    }

    public function edit($id)
    {
        $room = Room::findOrFail($id);
        return view('rooms.edit', compact('room'));
    }

    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);
        $room->update([
            'room_num'    => $request->room_num,
            'room_type'   => $request->room_type,
            'description' => $request->description,
            'price'       => $request->price,
            'status'      => $request->status,
        ]);
        return redirect('/rooms');
    }

    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();
        return redirect('/rooms');
    }
}
