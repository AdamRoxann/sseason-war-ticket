<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users'],
            'phone'    => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'id_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:25600'],
            'nik'      => ['required', 'digits:16', 'unique:users,nik'],
        ]);

        $data['id_proof_path'] = $request->file('id_proof')->store('user-id-proofs', 'public');
        unset($data['id_proof']);

        try {
            $user = User::create($data);
        } catch (UniqueConstraintViolationException) {
            Storage::disk('public')->delete($data['id_proof_path']);
            throw ValidationException::withMessages([
                'email' => 'An account with this email address already exists.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home');
    }
}
