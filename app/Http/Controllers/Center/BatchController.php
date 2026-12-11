<?php

namespace App\Http\Controllers\Center;

use App\Http\Controllers\Controller;
use App\Models\CenterBatch;
use App\Models\StudyCenter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BatchController extends Controller
{
    public function index(): View
    {
        $centerId = Auth::guard('center')->user()->studyCenter->id;
        $batches = CenterBatch::where('study_center_id', $centerId)
            ->latest()
            ->get();

        return view('center.batches', compact('batches'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->batchRules());
        $centerId = Auth::guard('center')->user()->studyCenter->id;

        DB::transaction(function () use ($validated, $centerId): void {
            StudyCenter::whereKey($centerId)->lockForUpdate()->firstOrFail();

            for ($attempt = 0; $attempt < 20; $attempt++) {
                $batchCode = sprintf('MB-BT-%s-%03d', now()->format('y'), random_int(0, 999));
                if (CenterBatch::where('study_center_id', $centerId)->where('batch_code', $batchCode)->exists()) {
                    continue;
                }

                CenterBatch::create([
                    'study_center_id' => $centerId,
                    'batch_code' => $batchCode,
                    ...$validated,
                ]);

                return;
            }

            throw ValidationException::withMessages([
                'name' => 'A unique batch code could not be generated. Please try again.',
            ]);
        });

        return redirect()
            ->route('center.batches')
            ->with('status', 'Batch created successfully.');
    }

    public function edit(CenterBatch $batch): View
    {
        $centerId = Auth::guard('center')->user()->studyCenter->id;
        $batch = CenterBatch::where('study_center_id', $centerId)->findOrFail($batch->id);

        return view('center.batch-edit', compact('batch'));
    }

    public function update(Request $request, CenterBatch $batch): RedirectResponse
    {
        $validated = $request->validate($this->batchRules());
        $centerId = Auth::guard('center')->user()->studyCenter->id;
        $batch = CenterBatch::where('study_center_id', $centerId)->findOrFail($batch->id);
        $batch->update($validated);

        return redirect()
            ->route('center.batches')
            ->with('status', 'Batch updated successfully.');
    }

    private function batchRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'delivery_mode' => ['required', Rule::in(['Offline', 'Online', 'Both'])],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ];
    }
}
