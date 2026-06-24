<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Cliente;

class AuthController extends Controller
{
    public function showLogin()    { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }
    public function showForgot()   { return view('auth.forgot'); }

    public function login(Request $r)
    {
        $r->validate([
            'correo' => 'required|email',
            'contrasena' => 'required',
        ]);

        $user = User::where('correo', $r->correo)->with('tipo')->first();
        if (!$user || !Hash::check($r->contrasena, $user->contrasena)) {
            return back()->with('error', 'Credenciales inválidas')->withInput();
        }
        if ($user->estado !== 'activo') {
            return back()->with('error', 'Cuenta inactiva o bloqueada');
        }

        $rol = $user->tipo->nombre_tipo ?? 'Cliente';

        session(['user' => [
            'id' => $user->id_usuario,
            'usuario' => $user->usuario,
            'correo' => $user->correo,
            'rol' => $rol,
        ]]);

        $user->ultimo_acceso = now();
        $user->save();

        if ($rol === 'Administrador')          return redirect()->route('admin.dashboard');
        if (in_array($rol, ['Agente','Asesor'])) return redirect()->route('agente.dashboard');
        return redirect()->route('home')->with('success', 'Bienvenido '.$user->usuario);
    }

    public function register(Request $r)
    {
        $r->validate([
            'usuario' => 'required|min:3|max:50|unique:usuarios,usuario',
            'correo' => 'required|email|unique:usuarios,correo',
            'contrasena' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'usuario' => $r->usuario,
            'correo' => $r->correo,
            'contrasena' => Hash::make($r->contrasena),
            'id_tipo_usuario' => 3,
            'estado' => 'activo',
        ]);

        return redirect()->route('login')->with('success', 'Cuenta creada, ya puedes iniciar sesión');
    }

    public function logout(Request $r)
    {
        session()->forget('user');
        return redirect()->route('home');
    }

    public function forgot(Request $r)
    {
        $r->validate(['correo' => 'required|email']);

        $user = User::where('correo', $r->correo)->first();

        // Respuesta genérica para no revelar si el correo existe
        if (!$user) {
            return back()->with('success', 'Si el correo existe enviaremos instrucciones.');
        }

        $token = Str::random(64);
        $user->token_recuperacion = hash('sha256', $token);
        $user->save();

        $resetUrl = route('password.reset', ['token' => $token]);

        Mail::raw(
            "Hola {$user->usuario},\n\nPara restablecer tu contraseña haz clic en el siguiente enlace (válido por 1 hora):\n\n{$resetUrl}\n\nSi no solicitaste esto, ignora este mensaje.",
            fn($m) => $m->to($user->correo)->subject('Restablece tu contraseña — FincaRaízPro')
        );

        return back()->with('success', 'Si el correo existe enviaremos instrucciones.');
    }

    public function showReset(Request $r, string $token)
    {
        return view('auth.reset', ['token' => $token]);
    }

    public function reset(Request $r)
    {
        $r->validate([
            'token'      => 'required|string',
            'contrasena' => 'required|min:8|confirmed',
        ]);

        $hashed = hash('sha256', $r->token);
        $user = User::where('token_recuperacion', $hashed)->first();

        if (!$user) {
            return back()->with('error', 'El enlace es inválido o ya fue usado.');
        }

        $user->contrasena = Hash::make($r->contrasena);
        $user->token_recuperacion = null;
        $user->save();

        return redirect()->route('login')->with('success', 'Contraseña actualizada. Ya puedes iniciar sesión.');
    }
}
