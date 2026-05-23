<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\PaymentReceivedMail;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $booking = null;

        if ($request->has('booking_id')) {
            $booking = Booking::with('car')
                ->where('BookingID', $request->booking_id)
                ->where('CustomerID', Auth::id())
                ->where('BookingStatus', 'Booked')
                ->first();
        }

        $payments = Payment::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('payments.index', compact('payments', 'booking'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'BookingID' => ['required'],
            'payment_method' => ['required', 'string'],
        ]);

        $booking = Booking::with(['car', 'user'])
            ->where('BookingID', $request->BookingID)
            ->where('CustomerID', Auth::id())
            ->where('BookingStatus', 'Booked')
            ->firstOrFail();

        Payment::create([
            'user_id' => Auth::id(),
            'car_name' => ($booking->car->Brand ?? 'Car') . ' ' . ($booking->car->Model ?? ''),
            'amount' => $booking->TotalAmount,
            'payment_method' => $request->payment_method,
            'status' => 'Paid',
            'reference_number' => 'RENTGO-' . strtoupper(Str::random(8)),
        ]);

        $booking->BookingStatus = 'Paid';
        $booking->save();

        if ($booking->user && $booking->user->email) {
            Mail::to($booking->user->email)->send(new PaymentReceivedMail($booking));
        }

        return redirect()->route('bookings.index')
            ->with('success', 'Payment successful! Booking is now marked as Paid. Email receipt sent.');
    }
}