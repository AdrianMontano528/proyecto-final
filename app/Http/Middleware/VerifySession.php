<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifySession
{
    /**
     * Clave de sesión que debe existir para considerar al usuario autenticado.
     */
    protected string $sessionKey = 'data_session';

    /**
     * Ruta de redirección cuando no hay sesión válida.
     */
    protected string $redirectTo = 'login';

    /**
     * Handle an incoming request.
     * Verifica que exista la sesión de usuario; si no, redirige al login.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->exists($this->sessionKey)) {
            return redirect()->route($this->redirectTo);
        }

        return $next($request);
    }
}
