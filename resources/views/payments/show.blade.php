<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b">
                    <div class="flex justify-between items-center">
                        <h2 class="text-2xl font-bold">Payment Receipt</h2>
                        <a href="{{ route('payments.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Back to Payments</a>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="border rounded-lg p-6 mb-6">
                        <div class="text-center mb-6">
                            <h3 class="text-xl font-bold">Salon Management System</h3>
                            <p class="text-gray-600">Payment Receipt</p>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-6 mb-6">
                            <div>
                                <p class="text-sm text-gray-600">Receipt #: {{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</p>
                                <p class="text-sm text-gray-600">Date: {{ $payment->payment_date->format('F j, Y g:i A') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-600">Payment Status: 
                                    <span class="font-semibold text-green-600">{{ ucfirst($payment->payment_status) }}</span>
                                </p>
                            </div>
                        </div>
                        
                        <div class="border-t border-b py-4 mb-4">
                            <div class="grid grid-cols-2 gap-4 mb-3">
                                <div>
                                    <p class="text-sm text-gray-600">Customer Name:</p>
                                    <p class="font-semibold">{{ $payment->appointment->customer_name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Customer Email:</p>
                                    <p class="font-semibold">{{ $payment->appointment->customer_email }}</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-600">Service:</p>
                                    <p class="font-semibold">{{ $payment->appointment->service->name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Appointment Date:</p>
                                    <p class="font-semibold">{{ \Carbon\Carbon::parse($payment->appointment->appointment_date)->format('F j, Y') }} at {{ \Carbon\Carbon::parse($payment->appointment->appointment_time)->format('g:i A') }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <table class="w-full">
                                <tr class="border-b">
                                    <td class="py-2">Service Charge:</td>
                                    <td class="py-2 text-right">₱{{ number_format($payment->amount, 2) }}</td>
                                </tr>
                                <tr class="border-b">
                                    <td class="py-2 font-bold">Total Paid:</td>
                                    <td class="py-2 text-right font-bold text-green-600">₱{{ number_format($payment->amount, 2) }}</td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="text-sm text-gray-600 mt-4">
                            <p>Payment Method: {{ ucfirst($payment->payment_method) }}</p>
                            @if($payment->transaction_id)
                                <p>Transaction ID: {{ $payment->transaction_id }}</p>
                            @endif
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <button onclick="window.print()" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                            Print Receipt
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>