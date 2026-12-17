<?php
namespace App\Http\Controllers;

use App\Models\Qualification;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class QualificationController extends Controller
{
    public function index(): View
    {
        return view('admin.qualifications.index', [
            'qualifications' => Qualification::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.qualifications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $qualification = Qualification::create($validated);

        app(ActivityLogger::class)->log(
            'Created',
            'Qualifications',
            'Created qualification: ' . $qualification->name,
            $qualification,
            null,
            [
                'name' => $qualification->name,
                'category' => $qualification->category,
                'description' => $qualification->description,
                'status' => $qualification->status,
            ]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Qualification added successfully.',
                'qualification' => [
                    'id' => $qualification->id,
                    'name' => $qualification->name,
                    'category' => $qualification->category,
                    'description' => $qualification->description,
                    'status' => $qualification->status,
                ],
            ], 201);
        }

        return redirect()
            ->route('admin.qualifications.index')
            ->with('success', 'Qualification added successfully.');
    }

    public function edit(Qualification $qualification): View
    {
        return view('admin.qualifications.edit', [
            'qualification' => $qualification,
        ]);
    }

    public function update(
        Request $request,
        Qualification $qualification
    ): RedirectResponse {
        $oldValues = [
            'name' => $qualification->name,
            'category' => $qualification->category,
            'description' => $qualification->description,
            'status' => $qualification->status,
        ];

        $validated = $request->validate($this->rules());

        $qualification->update($validated);

        $newValues = [
            'name' => $qualification->name,
            'category' => $qualification->category,
            'description' => $qualification->description,
            'status' => $qualification->status,
        ];

        app(ActivityLogger::class)->log(
            'Updated',
            'Qualifications',
            'Updated qualification: ' . $qualification->name,
            $qualification,
            $oldValues,
            $newValues
        );

        return redirect()
            ->route('admin.qualifications.index')
            ->with('success', 'Qualification updated successfully.');
    }

    public function destroy(Qualification $qualification): RedirectResponse
    {
        $oldValues = [
            'name' => $qualification->name,
            'category' => $qualification->category,
            'description' => $qualification->description,
            'status' => $qualification->status,
        ];

        $qualificationName = $qualification->name;

        $qualification->delete();

        app(ActivityLogger::class)->log(
            'Deleted',
            'Qualifications',
            'Deleted qualification: ' . $qualificationName,
            $qualification,
            $oldValues,
            null
        );

        return redirect()
            ->route('admin.qualifications.index')
            ->with('success', 'Qualification deleted successfully.');
    }

    private function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('qualifications', 'name')
                    ->ignore(request()->route('qualification')),
            ],
            'category' => [
                'required',
                Rule::in([
                    'Education',
                    'Eligibility',
                    'Experience',
                    'Training',
                    'Other',
                ]),
            ],
            'description' => ['nullable', 'string'],
            'status' => [
                'required',
                Rule::in(['Active', 'Inactive']),
            ],
        ];
    }
}
