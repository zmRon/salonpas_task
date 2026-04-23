<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h2 class="text-2xl font-bold mb-6">Book New Appointment</h2>
                
                <form method="POST" action="{{ route('appointments.store') }}">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Customer Details</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Full Name <span class="text-red-500">*</span></label>
                                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500 @error('customer_name') border-red-500 @enderror" required>
                                    @error('customer_name')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Email Address <span class="text-red-500">*</span></label>
                                    <input type="email" name="customer_email" value="{{ old('customer_email') }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500 @error('customer_email') border-red-500 @enderror" required>
                                    @error('customer_email')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Phone Number <span class="text-red-500">*</span></label>
                                    <input type="tel" name="customer_phone" value="{{ old('customer_phone') }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500 @error('customer_phone') border-red-500 @enderror" required>
                                    @error('customer_phone')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Appointment Details</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Select Service <span class="text-red-500">*</span></label>
                                    <select name="service_id" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500 @error('service_id') border-red-500 @enderror" required>
                                        <option value="">Choose a service</option>
                                        @foreach($services as $service)
                                            <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                                {{ $service->name }} - ₱{{ number_format($service->price, 2) }} ({{ $service->duration }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('service_id')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Appointment Date <span class="text-red-500">*</span></label>
                                    <input type="date" name="appointment_date" value="{{ old('appointment_date') }}" min="{{ date('Y-m-d') }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500 @error('appointment_date') border-red-500 @enderror" required>
                                    @error('appointment_date')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Appointment Time <span class="text-red-500">*</span></label>
                                    <select name="appointment_time" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500 @error('appointment_time') border-red-500 @enderror" required>
                                        <option value="">Select time</option>
                                        @php
                                            $times = ['09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '12:00', '12:30', '13:00', '13:30', '14:00', '14:30', '15:00', '15:30', '16:00', '16:30', '17:00'];
                                        @endphp
                                        @foreach($times as $time)
                                            <option value="{{ $time }}" {{ old('appointment_time') == $time ? 'selected' : '' }}>
                                                {{ date('g:i A', strtotime($time)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('appointment_time')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 mt-8 pt-6 border-t">
                        <a href="{{ route('appointments.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
                            Cancel
                        </a>
                        <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition">
                            Book Appointment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>