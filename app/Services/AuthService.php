<?php
namespace App\Services;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    public function login(array $credentials): bool
    {
        $remember = !empty($credentials['remember']); // handles 'on', true, 1 all correctly

        return Auth::attempt([
            'email'    => $credentials['email'],
            'password' => $credentials['password'],
        ], $remember);
    }

    public function logout(): void
    {
        Auth::logout();
    }

    /**
     * Register a new user.
     * Public registration always creates a CANDIDATE account.
     */
    public function register(array $data): User
    {
        // Resolve the candidate role id safely
        $candidateRole = Role::where('name', 'candidate')->first();

        if (!$candidateRole) {
            // Fallback: try common French variant or create it
            $candidateRole = Role::firstOrCreate(['name' => 'candidate']);
        }

        return User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
            'role_id'  => $candidateRole->id,
        ]);
    }

    public function loginUser(User $user): void
    {
        Auth::login($user);
    }

    public function updateProfile(User $user, array $data): bool
    {
        $user->name = $data['name'];
        if ($user->email !== $data['email']) {
            $user->email = $data['email'];
        }
        $user->save();

        if ($user->employee) {
            $user->employee->update([
                'telephone' => $data['telephone'] ?? $user->employee->telephone,
                'adresse' => $data['adresse'] ?? $user->employee->adresse,
                'date_naissance' => $data['date_naissance'] ?? $user->employee->date_naissance,
                'sexe' => $data['sexe'] ?? $user->employee->sexe,
            ]);
        }

        return true;
    }
}

