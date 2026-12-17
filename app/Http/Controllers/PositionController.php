<?php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Models\JobPosting;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PositionController extends Controller
{
    public function index(): View
    {
        return view('admin.positions.index', [
            'positions' => Position::query()->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.positions.create');
    }

    public function show(Position $position): View
    {
        return view('admin.positions.show', [
            'position' => $position,
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate($this->rules());

        $position = Position::create($validated);

        app(ActivityLogger::class)->log(
            'Created',
            'Positions',
            'Created position: ' . $position->title,
            $position,
            null,
            [
                'title' => $position->title,
                'description' => $position->description,
                'status' => $position->status,
            ]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Position added successfully!',
                'data' => $position,
            ], 201);
        }

        return redirect()
            ->route('admin.positions.index')
            ->with('success', 'Position added successfully.');
    }

    public function edit(Position $position): View
    {
        return view('admin.positions.edit', [
            'position' => $position,
        ]);
    }

    public function update(
        Request $request,
        Position $position
    ): RedirectResponse|JsonResponse {
        $validated = $request->validate($this->rules());

        $oldValues = [
            'title' => $position->title,
            'description' => $position->description,
            'status' => $position->status,
        ];

        $position->update($validated);

        $newValues = [
            'title' => $position->title,
            'description' => $position->description,
            'status' => $position->status,
        ];

        app(ActivityLogger::class)->log(
            'Updated',
            'Positions',
            'Updated position: ' . $position->title,
            $position,
            $oldValues,
            $newValues
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Position updated successfully!',
                'data' => $position->fresh(),
            ]);
        }

        return redirect()
            ->route('admin.positions.index')
            ->with('success', 'Position updated successfully.');
    }

    public function destroy(
        Request $request,
        Position $position
    ): RedirectResponse|JsonResponse {
        // Prevent deleting positions already assigned to job postings.
        $isUsed = JobPosting::where('position_id', $position->id)->exists();

        if ($isUsed) {
            $message = 'This position cannot be deleted because it is already assigned to a job posting.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('admin.positions.index')
                ->with('error', $message);
        }

        $oldValues = [
            'title' => $position->title,
            'description' => $position->description,
            'status' => $position->status,
        ];

        $positionTitle = $position->title;

        $position->delete();

        app(ActivityLogger::class)->log(
            'Deleted',
            'Positions',
            'Deleted position: ' . $positionTitle,
            $position,
            $oldValues,
            null
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Position deleted successfully!',
            ]);
        }

        return redirect()
            ->route('admin.positions.index')
            ->with('success', 'Position deleted successfully.');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ];
    }
}
