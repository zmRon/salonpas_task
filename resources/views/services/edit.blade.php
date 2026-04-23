<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h2 class="text-2xl font-bold mb-6">Edit Service</h2>
                
                <form method="POST" action="{{ route('services.update', $service) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Service Name</label>
                        <input type="text" name="name" value="{{ old('name', $service->name) }}" class="w-full px-3 py-2 border rounded-lg" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Price</label>
                        <input type="number" name="price" step="0.01" value="{{ old('price', $service->price) }}" class="w-full px-3 py-2 border rounded-lg" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Duration</label>
                        <input type="text" name="duration" value="{{ old('duration', $service->duration) }}" placeholder="e.g., 30 mins, 1 hour" class="w-full px-3 py-2 border rounded-lg" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                        <textarea name="description" rows="3" class="w-full px-3 py-2 border rounded-lg">{{ old('description', $service->description) }}</textarea>
                    </div>
                    
                    <div class="flex justify-end">
                        <a href="{{ route('services.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 mr-2">Cancel</a>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Update Service</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout><x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h2 class="text-2xl font-bold mb-6">Edit Service</h2>
                
                <form method="POST" action="{{ route('services.update', $service) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Service Name</label>
                        <input type="text" name="name" value="{{ old('name', $service->name) }}" class="w-full px-3 py-2 border rounded-lg" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Price</label>
                        <input type="number" name="price" step="0.01" value="{{ old('price', $service->price) }}" class="w-full px-3 py-2 border rounded-lg" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Duration</label>
                        <input type="text" name="duration" value="{{ old('duration', $service->duration) }}" placeholder="e.g., 30 mins, 1 hour" class="w-full px-3 py-2 border rounded-lg" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                        <textarea name="description" rows="3" class="w-full px-3 py-2 border rounded-lg">{{ old('description', $service->description) }}</textarea>
                    </div>
                    
                    <div class="flex justify-end">
                        <a href="{{ route('services.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 mr-2">Cancel</a>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Update Service</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>