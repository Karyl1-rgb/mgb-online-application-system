<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Requirement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RequirementApiController extends Controller
{
    // Public: View active requirements
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Requirement::where('status', 'Active')
                ->latest()
                ->get()
        ]);
    }

    // Protected: Add requirement
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:requirements,name',
            'description' => 'nullable|string',
            'is_required' => 'required|boolean',
            'status' => 'required|in:Active,Inactive',
        ]);

        $requirement = Requirement::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Requirement added successfully!',
            'data' => $requirement
        ], 201);
    }

    // Protected: View one requirement
    public function show(string $id)
    {
        $requirement = Requirement::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $requirement
        ]);
    }

    // Protected: Update requirement
    public function update(Request $request, string $id)
    {
        $requirement = Requirement::findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('requirements', 'name')
                    ->ignore($requirement->id),
            ],
            'description' => 'nullable|string',
            'is_required' => 'required|boolean',
            'status' => 'required|in:Active,Inactive',
        ]);

        $requirement->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Requirement updated successfully!',
            'data' => $requirement
        ]);
    }

    // Protected: Delete requirement
    public function destroy(string $id)
    {
        $requirement = Requirement::findOrFail($id);

        $requirement->delete();

        return response()->json([
            'success' => true,
            'message' => 'Requirement deleted successfully!'
        ]);
    }
}
