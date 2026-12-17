<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionApiController extends Controller
{
    // Display all positions
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Position::latest()->get()
        ]);
    }

    // Store a new position
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:Active,Inactive',
        ]);

        $position = Position::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Position added successfully!',
            'data' => $position
        ], 201);
    }

    // Display one position
    public function show(string $id)
    {
        $position = Position::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $position
        ]);
    }

    // Update a position
    public function update(Request $request, string $id)
    {
        $position = Position::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:Active,Inactive',
        ]);

        $position->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Position updated successfully!',
            'data' => $position
        ]);
    }

    // Delete a position
    public function destroy(string $id)
    {
        $position = Position::findOrFail($id);

        $position->delete();

        return response()->json([
            'success' => true,
            'message' => 'Position deleted successfully!'
        ]);
    }
}