<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\MemberProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index()
    {
        $members = User::where('role', 'member')->with('memberProfile')->paginate(10);
        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'full_name' => 'required|string|max:255',
            'membership_level' => 'required|in:Bronze,Gold,Platinum',
            'unit_name' => 'nullable|string',
            'booking_scheme' => 'required|in:Fixed Week,Floating Week,Full Flex',
            'contract_start_date' => 'nullable|date',
            'maintenance_fee' => 'nullable|numeric',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'member',
        ]);

        MemberProfile::create([
            'user_id' => $user->id,
            'full_name' => $validated['full_name'],
            'membership_level' => $validated['membership_level'],
            'unit_name' => $validated['unit_name'] ?? 'Sunflower',
            'booking_scheme' => $validated['booking_scheme'],
            'contract_start_date' => $validated['contract_start_date'] ?? now(),
            'contract_end_date' => \Carbon\Carbon::parse($validated['contract_start_date'] ?? now())->addYears(20),
            'maintenance_fee' => $validated['maintenance_fee'] ?? 600000,
            'total_night_left' => 7,
            'join_date' => now(),
        ]);

        return redirect()->route('admin.members.index')->with('success', 'Member created successfully.');
    }

    public function edit(User $member)
    {
        $member->load('memberProfile');
        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, User $member)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($member->id)],
            'full_name' => 'required|string|max:255',
            'membership_level' => 'required|in:Bronze,Gold,Platinum',
            'unit_name' => 'nullable|string',
            'booking_scheme' => 'required|in:Fixed Week,Floating Week,Full Flex',
            'total_night_left' => 'required|integer|min:0',
            'maintenance_fee' => 'required|numeric',
        ]);

        $member->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        $member->memberProfile()->updateOrCreate(
            ['user_id' => $member->id],
            [
                'full_name' => $validated['full_name'],
                'membership_level' => $validated['membership_level'],
                'unit_name' => $validated['unit_name'] ?? $member->memberProfile->unit_name,
                'booking_scheme' => $validated['booking_scheme'],
                'total_night_left' => $validated['total_night_left'],
                'maintenance_fee' => $validated['maintenance_fee'],
                // Keep existing dates if not updated via form (simplicity)
            ]
        );

        return redirect()->route('admin.members.index')->with('success', 'Member updated successfully.');
    }

    public function destroy(User $member)
    {
        $member->delete();
        return redirect()->route('admin.members.index')->with('success', 'Member deleted successfully.');
    }
}
