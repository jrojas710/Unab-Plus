<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        // 1. VALIDACIÓN (Aquí es donde te rebota si la clave es < 8 caracteres)
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. CREACIÓN DEL USUARIO
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student',    // Rol por defecto
            'type' => 'external',   // Tipo por defecto
        ]);

        // 3. CREAR BILLETERA AUTOMÁTICA (Para que no de error de saldo)
        Wallet::create([
            'user_id' => $user->id,
            'balance' => 0,
        ]);

        event(new Registered($user));

        Auth::login($user);

        // 4. REDIRECCIÓN CON MENSAJE DE ÉXITO
        return redirect()->route('dashboard')->with('success', '¡Bienvenido Camilo! Tu cuenta UNAB Plus ha sido creada con éxito.');
    }
}