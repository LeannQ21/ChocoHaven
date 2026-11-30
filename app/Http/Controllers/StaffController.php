<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AvatarService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class StaffController extends Controller
{
    public function __construct(
        private AvatarService $avatars
    ) {
    }

    public function index(): View
    {
        $users = User::orderBy('full_name')->paginate(10);

        return view('staff.index', compact('users'));
    }

    public function create(): View
    {
        return view('staff.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->saveStaff($request, new User());

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff account created successfully.');
    }

    public function edit(User $user): View
    {
        return view('staff.edit', compact('user'));
    }

    public function update(
        Request $request,
        User $user
    ): RedirectResponse {
        $this->saveStaff($request, $user);

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff account updated successfully.');
    }

    public function destroy(
        Request $request,
        User $user
    ): RedirectResponse {
        if ($user->is($request->user())) {
            return back()->withErrors([
                'staff' => 'You cannot delete your currently signed-in account.',
            ]);
        }

        $user->delete();

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff account deleted successfully.');
    }

    private function saveStaff(
        Request $request,
        User $user
    ): void {
        $data = $request->validate([
            'username' => [
                'required',
                'string',
                'alpha_dash:ascii',
                'max:50',
                Rule::unique('users', 'username')->ignore($user->getKey()),
            ],
            'full_name' => [
                'required',
                'string',
                'max:100',
            ],
            'password' => [
                $user->exists ? 'nullable' : 'required',
                'string',
                'min:12',
                'max:72',
                'confirmed',
            ],
            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:max_width=4096,max_height=4096',
            ],
        ]);

        unset($data['avatar']);

        if (! $request->filled('password')) {
            unset($data['password']);
        }

        $previousAvatar = $user->avatar;
        $newAvatar = null;

        try {
            if ($request->hasFile('avatar')) {
                $newAvatar = $this->avatars->store(
                    $request->file('avatar')
                );

                $data['avatar'] = $newAvatar;
            }

            $user->fill($data);
            $user->save();
        } catch (Throwable $exception) {
            if ($newAvatar) {
                Storage::disk('public')->delete($newAvatar);
            }

            throw $exception;
        }

        if ($newAvatar && $previousAvatar) {
            Storage::disk('public')->delete($previousAvatar);
        }
    }
}