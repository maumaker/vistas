<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Importante importar esta clase
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validamos que el formulario traiga correo y contraseña
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Intentamos iniciar sesión con esos datos
        if (Auth::attempt($credentials)) {
            
            // 3. Si es correcto, regeneramos la sesión por seguridad
            $request->session()->regenerate();

            // 4. Redireccionamos a la ruta protegida (ejemplo: /panelbienvenida/panel)
            // intended() lo manda a donde quería ir, o a /panelbienvenida/panel por defecto.
            return redirect()->intended('/panelbienvenida/panel'); 
        }

        // 5. Si la contraseña o correo están mal, lo regresamos con un error
        return back()->withErrors([
            'email' => 'Las credenciales no coinciden con nuestros registros.',
        ])->onlyInput('email'); // Mantiene el correo escrito para no volver a teclearlo
    }
    public function logout(Request $request)
    {
        // 1. Cerramos la sesión del usuario
        Auth::logout();

        // 2. Invalidamos la sesión actual para que no pueda ser secuestrada
        $request->session()->invalidate();

        // 3. Regeneramos el token de seguridad CSRF
        $request->session()->regenerateToken();

        // 4. Lo mandamos de regreso al login
        return redirect('/login');
    }
    // Método para mostrar el formulario HTML
    public function showRegister()
    {
        return view('usuarios.registro');
    }

    // Método para procesar los datos y crear al usuario
    public function register(Request $request)
    {
        // 1. Validamos que los datos vengan correctos
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'], // unique evita correos repetidos
            'password' => ['required', 'min:8', 'confirmed'], // confirmed obliga a que coincida con password_confirmation
        ]);

        // 2. Creamos al usuario en la Base de Datos
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Hash::make encripta la contraseña
        ]);

        // 3. (Opcional) Iniciar sesión automáticamente después de registrarse
        Auth::login($user);

        // 4. Lo mandamos directo a su panel
        return redirect('/panelbienvenida/panel');
    }
}
