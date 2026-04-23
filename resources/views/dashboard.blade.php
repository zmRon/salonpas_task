<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Salon Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">Total Services</div>
                    <div class="text-3xl font-bold">{{ \App\Models\Service::count() }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">Total Appointments</div>
                    <div class="text-3xl font-bold">{{ \App\Models\Appointment::count() }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">Pending Appointments</div>
                    <div class="text-3xl font-bold text-yellow-600">{{ \App\Models\Appointment::where('status', 'pending')->count() }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">Total Revenue</div>
                    <div class="text-3xl font-bold text-green-600">₱{{ number_format(\App\Models\Payment::where('payment_status', 'paid')->sum('amount'), 2) }}</div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b bg-gray-50">
                        <h3 class="font-semibold text-lg">Quick Actions</h3>
                    </div>
                    <div class="p-6 space-y-3">
                        <a href="{{ route('services.index') }}" class="block w-full text-center bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Manage Services</a>
                        <a href="{{ route('appointments.create') }}" class="block w-full text-center bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">New Appointment</a>
                        <a href="{{ route('payments.history') }}" class="block w-full text-center bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600">Payment History</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>