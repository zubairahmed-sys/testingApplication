<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EmployeeProfileController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function index(): View
    {
        /** @var User $employee */
        $employee = Auth::guard('employee')->user();
        $employee->load('employeeProfile');

        return view('employee.profile.index', [
            'roleKey' => 'employee',
            'roleLabel' => 'Employee',
            'pageTitle' => 'My Profile',
            'user' => $employee,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $employee */
        $employee = Auth::guard('employee')->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $employee->id],
            'phone' => ['nullable', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:100'],
            'zip' => ['nullable', 'string', 'max:20'],
            'gender' => ['nullable', 'string', 'max:20'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'current_password' => ['nullable', 'required_with:password', 'current_password:employee'],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ]);

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'city' => $data['city'] ?? null,
            'state' => $data['state'] ?? null,
            'zip' => $data['zip'] ?? null,
            'gender' => $data['gender'] ?? null,
        ];

        if (!empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        if ($request->hasFile('profile_image')) {
            $payload['profile_image'] = $this->storeProfileImage(
                $request->file('profile_image'),
                $employee->profile_image
            );
        }

        $employee->update($payload);
        $employee->employeeProfile()->updateOrCreate(
            ['employee_user_id' => $employee->id],
            [
                'client_user_id' => $employee->employeeProfile?->client_user_id,
                'phone' => $data['phone'] ?? null,
            ]
        );

        $this->auditLogger->log(
            $employee,
            'employee_profile_updated',
            'user',
            $employee->id,
            ['email' => $employee->email]
        );

        return back()->with('status', 'Profile updated successfully.');
    }

    private function storeProfileImage(UploadedFile $image, ?string $oldRelativePath): string
    {
        $directory = public_path('uploads/profiles');
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $extension = strtolower((string) $image->getClientOriginalExtension());
        $fileName = Str::uuid()->toString() . '.' . $extension;
        $image->move($directory, $fileName);
        $relativePath = 'uploads/profiles/' . $fileName;

        if (
            !empty($oldRelativePath)
            && str_starts_with($oldRelativePath, 'uploads/profiles/')
            && file_exists(public_path($oldRelativePath))
        ) {
            unlink(public_path($oldRelativePath));
        }

        return $relativePath;
    }
}
