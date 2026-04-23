<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('appointment.service')->latest()->paginate(10);
        return view('payments.index', compact('payments'));
    }

    public function create(Appointment $appointment)
    {
        if ($appointment->payment) {
            return redirect()->route('payments.show', $appointment->payment)
                ->with('error', 'Payment already exists for this appointment.');
        }
        return view('payments.create', compact('appointment'));
    }

    public function store(Request $request, Appointment $appointment)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,card,online',
            'transaction_id' => 'nullable|string',
        ]);

        Payment::create([
            'appointment_id' => $appointment->id,
            'amount' => $appointment->total_price,
            'payment_status' => 'paid',
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
            'payment_date' => now(),
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment processed successfully.');
    }

    public function show(Payment $payment)
    {
        $payment->load('appointment.service');
        return view('payments.show', compact('payment'));
    }

    public function history()
    {
        $payments = Payment::with('appointment.service')->latest()->paginate(15);
        $totalPaid = Payment::where('payment_status', 'paid')->sum('amount');
        $totalUnpaid = Appointment::whereDoesntHave('payment')->sum('total_price');
        
        return view('payments.history', compact('payments', 'totalPaid', 'totalUnpaid'));
    }
}