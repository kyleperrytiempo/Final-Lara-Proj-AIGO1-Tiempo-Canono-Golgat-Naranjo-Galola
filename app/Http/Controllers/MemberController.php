<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $members = Member::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('fullname', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('yr_lvl', 'like', "%{$search}%")
                      ->orWhere('course', 'like', "%{$search}%")
                      ->orWhere('contact', 'like', "%{$search}%");
                });
            })
            ->latest('member_id')
            ->paginate(10)
            ->withQueryString();

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fullname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:members,email'],
            'yr_lvl' => ['required', 'string', 'max:50'],
            'course' => ['required', 'string', 'max:100'],
            'contact' => ['required', 'string', 'max:50'],
        ]);

        Member::create($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Member record created successfully.');
    }

    public function show(Member $member)
    {
        return view('members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'fullname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('members', 'email')->ignore($member->member_id, 'member_id')],
            'yr_lvl' => ['required', 'string', 'max:50'],
            'course' => ['required', 'string', 'max:100'],
            'contact' => ['required', 'string', 'max:50'],
        ]);

        $member->update($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Member record updated successfully.');
    }

    public function destroy(Member $member)
    {
        $user = auth()->user();

        if (! $user || ($user->role ?? null) !== 'admin') {
            abort(403, 'Only Admin users can delete records.');
        }

        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('success', 'Member record deleted successfully.');
    }
}