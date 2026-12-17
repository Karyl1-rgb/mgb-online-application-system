<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Qualification;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QualificationApiController extends Controller
{
    // Public: Retrieve active qualifications
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Qualification::where('status', 'Active')
                ->latest()
                ->get()
        ]);
    }

    // Protected: Add qualification
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:qualifications,name',
            'category' => [
                'required',
                Rule::in([
                    'Education',
                    'Eligibility',
                    'Experience',
                    'Training',
                    'Other'
                ])
            ],
            'description' => 'nullable|string',
            'status' => 'required|in:Active,Inactive',
        ]);

        $qualification = Qualification::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Qualification added successfully!',
            'data' => $qualification
        ], 201);
    }

    // Protected: Retrieve one qualification
    public function show(string $id)
    {
        $qualification = Qualification::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $qualification
        ]);
    }

    // Protected: Update qualification
    public function update(Request $request, string $id)
    {
        $qualification = Qualification::findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('qualifications', 'name')
                    ->ignore($qualification->id),
            ],
            'category' => [
                'required',
                Rule::in([
                    'Education',
                    'Eligibility',
                    'Experience',
                    'Training',
                    'Other'
                ])
            ],
            'description' => 'nullable|string',
            'status' => 'required|in:Active,Inactive',
        ]);

        $qualification->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Qualification updated successfully!',
            'data' => $qualification
        ]);
    }

    // Protected: Delete qualification
    public function destroy(string $id)
    {
        $qualification = Qualification::findOrFail($id);

        $qualification->delete();

        return response()->json([
            'success' => true,
            'message' => 'Qualification deleted successfully!'
        ]);
    }
}
