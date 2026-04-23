<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b">
                    <div class="flex justify-between items-center">
                        <h2 class="text-2xl font-bold">Appointment Details</h2>
                        <div class="space-x-2">
                            <a href="{{ route('appointments.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Back to List</a>
                            @if(!$appointment->payment)
                                <a href="{{ route('payments.create', $appointment) }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Process Payment</a>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Customer Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Name:</label>
                                    <p class="mt-1">{{ $appointment->customer_name }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Email:</label>
                                    <p class="mt-1">{{ $appointment->customer_email }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Phone:</label>
                                    <p class="mt-1">{{ $appointment->customer_phone }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Appointment Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Service:</label>
                                    <p class="mt-1">{{ $appointment->service->name }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Date:</label>
                                    <p class="mt-1">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('l, F j, Y') }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Time:</label>
                                    <p class="mt-1">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Duration:</label>
                                    <p class="mt-1">{{ $appointment->service->duration }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Price:</label>
                                    <p class="mt-1 text-xl font-bold text-green-600">₱{{ number_format($appointment->total_price, 2) }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Status:</label>
                                    <p class="mt-1">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $appointment->status == 'confirmed' ? 'bg-green-100 text-green-800' : 
                                               ($appointment->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                               ($appointment->status == 'completed' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800')) }}">
                                            {{ ucfirst($appointment->status) }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if($appointment->payment)
                    <div class="mt-8 pt-6 border-t">
                        <h3 class="text-lg font-semibold mb-4">Payment Information</h3>
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="text-sm font-medium text-gray-500">Payment Status:</label>
                                <p class="mt-1">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        {{ ucfirst($appointment->payment->payment_status) }}
                                    </span>
                                </p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Payment Method:</label>
                                <p class="mt-1">{{ ucfirst($appointment->payment->payment_method) }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Payment Date:</label>
                                <p class="mt-1">{{ \Carbon\Carbon::parse($appointment->payment->payment_date)->format('F j, Y g:i A') }}</p>
                            </div>
                            @if($appointment->payment->transaction_id)
                            <div>
                                <label class="text-sm font-medium text-gray-500">Transaction ID:</label>
                                <p class="mt-1">{{ $appointment->payment->transaction_id }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>