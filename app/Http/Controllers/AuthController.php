<?php

namespace App\Http\Controllers;

use App\Models\Login;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{

    // Mostrar formulario
    public function index()
    {

        return view('login.login');
    }

    // Iniciar sesión
    public function login(Request $request)
    {
        try {

            $usuario = Login::where('usuario', $request->usuario)
                            ->where('estado', 'A')
                            ->first();

            if ($usuario && Hash::check($request->password, $usuario->password))
            {
                // Crear sesión
                $request->session()->put('data_session', [
                    'id' => $usuario->id,
                    'usuario' => $usuario->usuario
                ]);

                return redirect('/dashboard');
            }

            return back()->with('error', 'Credenciales incorrectas');

        } catch (Exception $e) {


            Log::error('Error en login: '.$e->getMessage());

            return back()->with('error', 'Ocurrió un error inesperado, intenta nuevamente');
        }
    }


    // Cerrar sesión
    public function logout(Request $request)
    {
        $request->session()->forget('data_session');

        return redirect('/');
    }


}
