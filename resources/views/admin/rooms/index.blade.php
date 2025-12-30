@extends('layouts.app-terra')

@section('title', 'Manage Rooms')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Manage Rooms</h1>
        <p class="text-gray-500 text-sm md:text-base">List of all hotel rooms</p>
    </div>
    <div class="flex items-center gap-2 md:gap-3 ml-auto md:ml-0">
        <a href="{{ route('admin.rooms.create') }}" class="flex items-center gap-2 px-4 py-2.5 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200 cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Add Room</span>
        </a>
    </div>
</div>

<div class="bg-white rounded-card border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Image</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Name</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Type</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Price</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Status</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($rooms as $room)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        @if($room->image)
                        <img src="{{ Storage::url($room->image) }}" alt="{{ $room->name }}" class="w-16 h-10 object-cover rounded">
                        @else
                        <div class="w-16 h-10 bg-gray-200 rounded flex items-center justify-center text-xs text-gray-500">No Image</div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-sm font-semibold text-foreground">{{ $room->name }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $room->type }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">Rp {{ number_format($room->price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                            {{ $room->status === 'available' ? 'bg-green-100 text-green-700' : 
                               ($room->status === 'maintenance' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                            {{ ucfirst($room->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.rooms.edit', $room->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                <i data-lucide="edit-2" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST" onsubmit="return confirm('Are you sure?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $rooms->links() }}
    </div>
</div>
@endsection