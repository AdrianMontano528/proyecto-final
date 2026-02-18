<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\User;

class UsuarioController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function verificarLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $email = $request->email;
        $clave = sha1($request->password);

        $usuario = User::where(['email' => $email, 'password' => $clave])->first();

        if ($usuario !== null) {
            $data_session = [
                'status' => true,
                'nombre' => $usuario->name,
                'mensaje' => 'Bienvenido al sistema',
            ];

            Session::put('data_session', $data_session);

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Las credenciales no son correctas.',
        ]);
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('login');
    }

    public function verificador()
    {
        return "Prueba de entrada al sistema";
    }

    public function dashboard()
    {
        return view('dashboard');
    }
}
