<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ClientProfileController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function edit(): View
    {
        return view('client.profile.edit', [
            'roleKey' => 'client',
            'roleLabel' => 'Client',
            'pageTitle' => 'My Profile',
            'user' => auth('client')->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $client */
        $client = auth('client')->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $client->id],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'current_password' => ['nullable', 'required_with:password', 'current_password:client'],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ]);

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        if (!empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        if ($request->hasFile('profile_image')) {
            $payload['profile_image'] = $this->storeProfileImage(
                $request->file('profile_image'),
                $client->profile_image
            );
        }

        $client->update($payload);

        $this->auditLogger->log(
            $client,
            'client_profile_updated',
            'user',
            $client->id,
            ['email' => $client->email]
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
