<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b">
                    <h2 class="text-2xl font-bold">Payment History</h2>
                </div>
                
                <div class="grid grid-cols-2 gap-4 p-6 bg-gray-50">
                    <div class="bg-green-100 p-4 rounded">
                        <div class="text-sm text-gray-600">Total Paid</div>
                        <div class="text-2xl font-bold text-green-600">₱{{ number_format($totalPaid, 2) }}</div>
                    </div>
                    <div class="bg-yellow-100 p-4 rounded">
                        <div class="text-sm text-gray-600">Total Unpaid</div>
                        <div class="text-2xl font-bold text-yellow-600">₱{{ number_format($totalUnpaid, 2) }}</div>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Service</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Method</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($payments as $payment)
                            <tr>
                                <td class="px-6 py-4">{{ $payment->payment_date->format('M d, Y') }}</td>
                                <td class="px-6 py-4">{{ $payment->appointment->customer_name }}</td>
                                <td class="px-6 py-4">{{ $payment->appointment->service->name }}</td>
                                <td class="px-6 py-4">₱{{ number_format($payment->amount, 2) }}</td>
                                <td class="px-6 py-4">{{ ucfirst($payment->payment_method) }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded text-xs {{ $payment->payment_status == 'paid' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ ucfirst($payment->payment_status) }}
                                    </span>
                                </td>
                            </td>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-6">
                    {{ $payments->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>