@extends('layouts.app-terra')

@section('title', 'Manage Admins')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-foreground">Manage Admins</h1>
    <a href="{{ route('superadmin.admins.create') }}" class="bg-primary text-white px-4 py-2 rounded-button text-sm font-medium hover:bg-primary-hover">
        Add New Admin
    </a>
</div>

<div class="bg-white rounded-card shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Name</th>
                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Email</th>
                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Created At</th>
                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($admins as $admin)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 text-sm font-medium text-foreground">{{ $admin->name }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $admin->email }}</td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $admin->created_at->format('d M Y') }}</td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ route('superadmin.admins.edit', $admin) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium mr-3">Edit</a>
                    <form action="{{ route('superadmin.admins.destroy', $admin) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this admin?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-8 text-center text-gray-500 text-sm">No admins found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection