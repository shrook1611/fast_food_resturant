<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
   public function index(){
$bookings = Booking::all();
return view('admin.bookings.index',compact('bookings'));

   }

public function store(Request $request){
    $request->validate([
        'name'=>'required|string|max:255',
        'phone'=>'required|string|max:20',
        'email'=>'required|email|max:255',
        'number_of_guests'=>'required|integer|min:1',
        'booking_date'=>'required|date',
    ]);

    Booking::create([
        'user_id'=>auth()->user()->id,
        'name'=>$request->name,
        'phone'=>$request->phone,
        'email'=>$request->email,
        'number_of_guests'=>$request->number_of_guests,
        'booking_date'=>$request->booking_date,
    ]);

    return redirect()->back()->with('success','Booking created successfully');

}
public function show($id){
    $booking = Booking::findOrFail($id);
    return view('admin.book.show',compact('booking'));
}
public function delete($id){
    $booking = Booking::findOrFail($id);
    $booking->delete();
    return redirect()->back()->with('success','Booking deleted successfully');

}
}