<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h2 class="text-2xl font-bold mb-6">Process Payment</h2>
                
                <div class="bg-gray-50 p-4 rounded-lg mb-6">
                    <h3 class="font-semibold text-lg mb-2">Appointment Summary</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Customer:</p>
                            <p class="font-medium">{{ $appointment->customer_name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Service:</p>
                            <p class="font-medium">{{ $appointment->service->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Date:</p>
                            <p class="font-medium">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Amount Due:</p>
                            <p class="font-bold text-xl text-green-600">₱{{ number_format($appointment->total_price, 2) }}</p>
                        </div>
                    </div>
                </div>
                
                <form method="POST" action="{{ route('payments.store', $appointment) }}">
                    @csrf
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Payment Method <span class="text-red-500">*</span></label>
                            <select name="payment_method" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" required>
                                <option value="cash">Cash</option>
                                <option value="card">Credit/Debit Card</option>
                                <option value="online">Online Payment</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Transaction ID (Optional)</label>
                            <input type="text" name="transaction_id" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" placeholder="Enter transaction reference if applicable">
                        </div>
                        
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="text-sm text-blue-800">
                                <strong>Note:</strong> Payment will be marked as PAID immediately upon processing.
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 mt-8 pt-6 border-t">
                        <a href="{{ route('appointments.show', $appointment) }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
                            Cancel
                        </a>
                        <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition">
                            Process Payment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>