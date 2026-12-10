<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyCenter;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudyCenterController extends Controller
{
    public function index(): View
    {
        $centers = StudyCenter::query()
            ->with('portalUser')
            ->orderBy('name')
            ->get();

        return view('admin.centers.index', compact('centers'));
    }

    public function create(): View
    {
        return view('admin.centers.create', [
            'center' => new StudyCenter(['code' => $this->generateCenterCode()]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);

        DB::transaction(function () use ($validated): void {
            $portalUser = User::create([
                'name' => $validated['cp_name'],
                'email' => $validated['login_email'],
                'password' => $validated['password'],
                'role' => 'center',
            ]);

            StudyCenter::create($this->centerAttributes($validated) + [
                'portal_user_id' => $portalUser->id,
            ]);
        });

        return redirect()
            ->route('admin.centers.index')
            ->with('status', 'Study center created successfully.');
    }

    public function edit(StudyCenter $center): View
    {
        $center->load('portalUser');

        return view('admin.centers.create', compact('center'));
    }

    public function update(Request $request, StudyCenter $center): RedirectResponse
    {
        $center->load('portalUser');
        $validated = $this->validatedData($request, $center);

        DB::transaction(function () use ($center, $validated): void {
            $portalUser = $center->portalUser;
            $portalUser->name = $validated['cp_name'];
            $portalUser->email = $validated['login_email'];

            if ($validated['password'] !== null) {
                $portalUser->password = $validated['password'];
            }

            $portalUser->save();
            $center->update($this->centerAttributes($validated));
        });

        return redirect()
            ->route('admin.centers.index')
            ->with('status', 'Study center updated successfully.');
    }

    private function validatedData(Request $request, ?StudyCenter $center = null): array
    {
        if ($center) {
            $request->merge(['center_code' => $center->code]);
        }

        if (is_string($request->input('center_code'))) {
            $request->merge(['center_code' => strtoupper(trim($request->input('center_code')))]);
        }

        $codeRules = [
            'required',
            'string',
            'max:50',
            Rule::unique('study_centers', 'code')->ignore($center?->id),
        ];

        if (!$center) {
            $codeRules[] = 'regex:/^MV-\d{2}-\d{4}$/';
        }

        $validated = $request->validate([
            'center_name' => ['required', 'string', 'max:150'],
            'center_code' => $codeRules,
            'email' => ['required', 'email', 'max:255', Rule::unique('study_centers', 'email')->ignore($center?->id)],
            'center_phone' => ['nullable', 'string', 'max:12'],
            'address' => ['required', 'string', 'max:1000'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pin_code' => ['nullable', 'digits:6'],
            'center_type' => ['required', Rule::in([
                'Franchise Study Center',
                'Company Owned Branch',
                'Regional Hub',
            ])],
            'status' => ['required', Rule::in(['Active', 'Pending Setup', 'Inactive'])],
            'cp_name' => ['required', 'string', 'max:150'],
            'cp_phone' => ['required', 'regex:/^[0-9]{10}$/'],
            'cp_email' => ['nullable', 'email', 'max:255'],
            'cp_designation' => ['required', Rule::in([
                'Center Director',
                'Center Manager',
                'Franchise Partner',
                'Academic Coordinator',
            ])],
            'cp_address' => ['required', 'string', 'max:1000'],
            'login_email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($center?->portal_user_id),
            ],
            'password' => $center
                ? ['nullable', 'string', 'min:8', 'confirmed']
                : ['required', 'string', 'min:8', 'confirmed'],
            'portal_enabled' => ['sometimes', 'boolean'],
        ]);

        $validated['portal_enabled'] = $request->boolean('portal_enabled');
        $validated['password'] = $validated['password'] ?? null;

        return $validated;
    }

    private function centerAttributes(array $validated): array
    {
        return [
            'name' => $validated['center_name'],
            'code' => $validated['center_code'],
            'center_type' => $validated['center_type'],
            'email' => $validated['email'],
            'phone' => $validated['center_phone'] ?? null,
            'address' => $validated['address'],
            'city' => $validated['city'],
            'state' => $validated['state'] ?? null,
            'pin_code' => $validated['pin_code'] ?? null,
            'status' => $validated['status'],
            'is_portal_enabled' => $validated['portal_enabled'],
            'contact_person_name' => $validated['cp_name'],
            'contact_person_phone' => $validated['cp_phone'],
            'contact_person_email' => $validated['cp_email'] ?? null,
            'contact_person_designation' => $validated['cp_designation'],
            'contact_person_address' => $validated['cp_address'],
        ];
    }

    private function generateCenterCode(): string
    {
        do {
            $code = sprintf('MV-%s-%04d', now()->format('y'), random_int(0, 9999));
        } while (StudyCenter::query()->where('code', $code)->exists());

        return $code;
    }
}
