@extends('layouts.app-terra')

@section('title', 'Manage Members')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Manage Members</h1>
        <p class="text-gray-500 text-sm md:text-base">List of all registered members</p>
    </div>
    <div class="flex items-center gap-2 md:gap-3 ml-auto md:ml-0">
        <a href="{{ route('admin.members.create') }}" class="flex items-center gap-2 px-4 py-2.5 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200 cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Add Member</span>
        </a>
    </div>
</div>

<div class="bg-white rounded-card border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Name</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Type</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Nights Left</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Join Date</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($members as $member)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-xs font-bold text-gray-600">
                                {{ substr($member->name, 0, 2) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-foreground">{{ $member->memberProfile->full_name ?? $member->name }}</p>
                                <p class="text-xs text-gray-500">{{ $member->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $member->memberProfile->membership_level ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $member->memberProfile->total_night_left ?? 0 }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $member->memberProfile->join_date ? \Carbon\Carbon::parse($member->memberProfile->join_date)->format('d M Y') : '-' }}</td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.members.edit', $member->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                <i data-lucide="edit-2" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('admin.members.destroy', $member->id) }}" method="POST" onsubmit="return confirm('Are you sure?');" class="inline">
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
        {{ $members->links() }}
    </div>
</div>
@endsection