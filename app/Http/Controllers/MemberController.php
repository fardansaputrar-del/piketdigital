<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    /**
     * Display a listing of members.
     */
    public function index(Request $request): View
    {
        $query = Member::with('schedules');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->input('status') === 'active') {
                $query->where('is_active', true);
            } elseif ($request->input('status') === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $members = $query->orderBy('name', 'asc')->paginate(12)->withQueryString();
        $positions = ['Ketua', 'Wakil Koordinator', 'Koordinator Piket', 'Sekretaris', 'Bendahara', 'Anggota'];

        return view('members.index', compact('members', 'positions'));
    }

    /**
     * Store a newly created member in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:100'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        Member::create([
            'name' => $validated['name'],
            'position' => $validated['position'],
            'phone_number' => $validated['phone_number'] ?? null,
            'is_active' => $request->boolean('is_active', true),
            'avatar' => $avatarPath,
        ]);

        return redirect()->route('members.index')->with('toast', [
            'type' => 'success',
            'message' => 'Anggota baru '.$validated['name'].' berhasil ditambahkan!',
        ]);
    }

    /**
     * Update the specified member in storage.
     */
    public function update(Request $request, Member $member): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:100'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $data = [
            'name' => $validated['name'],
            'position' => $validated['position'],
            'phone_number' => $validated['phone_number'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($request->hasFile('avatar')) {
            if ($member->avatar && Storage::disk('public')->exists($member->avatar)) {
                Storage::disk('public')->delete($member->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $member->update($data);

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Data anggota '.$member->name.' berhasil diperbarui.',
        ]);
    }

    /**
     * Remove the specified member from storage.
     */
    public function destroy(Member $member): RedirectResponse
    {
        $name = $member->name;
        if ($member->avatar && Storage::disk('public')->exists($member->avatar)) {
            Storage::disk('public')->delete($member->avatar);
        }

        $member->delete();

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Anggota '.$name.' berhasil dihapus dari sistem.',
        ]);
    }

    /**
     * Toggle member active status.
     */
    public function toggleStatus(Member $member): RedirectResponse
    {
        $member->update(['is_active' => ! $member->is_active]);

        $statusText = $member->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Status anggota {$member->name} berhasil {$statusText}.",
        ]);
    }
}
