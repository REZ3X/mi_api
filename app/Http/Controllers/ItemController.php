<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class ItemController extends Controller
{
    protected $statuses = ['baik', 'rusak', 'dilelang', 'tidak dipakai'];

    public function index()
    {
        return response()->json(Item::with(['department', 'member'])->orderBy('inv_id')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'inv_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'serial_number' => 'required|string|max:255',
            'specification' => 'nullable|string',
            'status' => 'required|in:' . implode(',', $this->statuses),
            'department_id' => 'required|exists:departments,id',
            'member_id' => 'nullable|exists:members,id',
        ]);

        $item = Item::create($data);

        return response()->json($item->load(['department', 'member']), 201);
    }

    public function show(Item $item)
    {
        return response()->json($item->load(['department', 'member']));
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'inv_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'serial_number' => 'required|string|max:255',
            'specification' => 'nullable|string',
            'status' => 'required|in:' . implode(',', $this->statuses),
            'department_id' => 'required|exists:departments,id',
            'member_id' => 'nullable|exists:members,id',
        ]);

        $item->update($data);

        return response()->json($item->load(['department', 'member']));
    }

    public function destroy(Item $item)
    {
        $item->delete();

        return response()->json(null, 204);
    }
}