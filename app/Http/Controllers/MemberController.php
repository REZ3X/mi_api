<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;

class MemberController extends Controller
{
    public function index()
    {
        return response()->json(Member::with('department')->orderBy('name')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
        ]);

        $member = Member::create($data);

        return response()->json($member->load('department'), 201);
    }

    public function show(Member $member)
    {
        return response()->json($member->load('department'));
    }

    public function update(Request $request, Member $member)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
        ]);

        $member->update($data);

        return response()->json($member->load('department'));
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return response()->json(null, 204);
    }
}