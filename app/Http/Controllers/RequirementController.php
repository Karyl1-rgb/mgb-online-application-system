<?php
namespace App\Http\Controllers;

use App\Models\Requirement;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RequirementController extends Controller
{
    public function index(): View
    {
        return view('admin.requirements.index', [
            'requirements' => Requirement::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.requirements.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $requirement = Requirement::create($validated);

        app(ActivityLogger::class)->log(
            'Created',
            'Requirements',
            'Created requirement: ' . $requirement->name,
            $requirement,
            null,
            [
                'name' => $requirement->name,
                'description' => $requirement->description,
                'submission_type' => $requirement->submission_type,
                'status' => $requirement->status,
            ]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Requirement added successfully.',
                'requirement' => [
                    'id' => $requirement->id,
                    'name' => $requirement->name,
                    'description' => $requirement->description,
                    'submission_type' => $requirement->submission_type,
                    'status' => $requirement->status,
                ],
            ], 201);
        }

        return redirect()
            ->route('admin.requirements.index')
            ->with('success', 'Requirement added successfully.');
    }

    public function show(Requirement $requirement): View
    {
        return view('admin.requirements.show', [
            'requirement' => $requirement,
        ]);
    }

    public function edit(Requirement $requirement): View
    {
        return view('admin.requirements.edit', [
            'requirement' => $requirement,
        ]);
    }

    public function update(
        Request $request,
        Requirement $requirement
    ): RedirectResponse {
        $oldValues = [
            'name' => $requirement->name,
            'description' => $requirement->description,
            'submission_type' => $requirement->submission_type,
            'status' => $requirement->status,
        ];

        $validated = $request->validate($this->rules($requirement));

        $requirement->update($validated);

        $newValues = [
            'name' => $requirement->name,
            'description' => $requirement->description,
            'submission_type' => $requirement->submission_type,
            'status' => $requirement->status,
        ];

        app(ActivityLogger::class)->log(
            'Updated',
            'Requirements',
            'Updated requirement: ' . $requirement->name,
            $requirement,
            $oldValues,
            $newValues
        );

        return redirect()
            ->route('admin.requirements.index')
            ->with('success', 'Requirement updated successfully.');
    }

    public function destroy(Requirement $requirement): RedirectResponse
    {
        $oldValues = [
            'name' => $requirement->name,
            'description' => $requirement->description,
            'submission_type' => $requirement->submission_type,
            'status' => $requirement->status,
        ];

        $requirementName = $requirement->name;

        $requirement->delete();

        app(ActivityLogger::class)->log(
            'Deleted',
            'Requirements',
            'Deleted requirement: ' . $requirementName,
            $requirement,
            $oldValues,
            null
        );

        return redirect()
            ->route('admin.requirements.index')
            ->with('success', 'Requirement deleted successfully.');
    }

    
private function rules(?Requirement $requirement = null): array
{
    return [
        'name' => [
            'required',
            'string',
            'max:255',
            Rule::unique('requirements', 'name')
                ->ignore($requirement?->id),
        ],
        'description' => ['nullable', 'string'],
        'submission_type' => [
            'required',
            Rule::in([
                'Required',
                'Required - Allow Later Submission',
                'Optional',
            ]),
        ],
        'status' => [
            'required',
            Rule::in(['Active', 'Inactive']),
        ],
    ];
}

}
