<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index() {
        // Solo el admin puede ver la lista completa
        if (!Auth::user()->isAdmin()) {
            return abort(403, 'No tienes permiso para ver esta sección.');
        }
        $users = User::all();
        return view('vistaadmin', compact('users'));
    }

    public function edit($id) {
        $user = User::findOrFail($id);
        
        // Un usuario normal solo puede editar su propio perfil
        if (!Auth::user()->isAdmin() && Auth::id() != $user->id) {
            return abort(403);
        }
        
        return view('edit', compact('user'));
    }

    public function update(Request $request, $id) {
        $user = User::findOrFail($id);

        if (!Auth::user()->isAdmin() && Auth::id() != $user->id) {
            return abort(403);
        }

        $data = $request->all();

        // Si se cambia la contraseña, se encripta
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        $route = Auth::user()->isAdmin() ? 'admin' : 'perfil';
        return redirect()->route($route)->with('success', 'Datos actualizados.');
    }

    // REGISTRO SEGURO: Solo el admin debería poder usar esto según tus reglas
    public function store(Request $request) {
        if (!Auth::user()->isAdmin()) {
            return abort(403);
        }

        User::create([
            'name'      => $request->name,
            'last_name' => $request->last_name,
            'nickname'  => $request->nickname,
            'matricula' => $request->matricula,
            'carrera'   => $request->carrera,
            'age'       => $request->age,
            'email'     => $request->email,
            'role'      => $request->role ?? 'user',
            'password'  => Hash::make($request->matricula), // Encripta la matrícula como clave inicial
        ]);

        return redirect()->route('admin')->with('success', 'Halcón registrado con éxito.');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Auth::attempt encripta la clave escrita y la compara con la BD
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Redirección inteligente: Admin a panel, Usuario a torneos
            return Auth::user()->isAdmin() 
                ? redirect()->route('admin') 
                : redirect()->route('torneos');
        }

        return back()->withErrors(['email' => 'Credenciales incorrectas.']);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function destroy($id) {
        if (!Auth::user()->isAdmin()) {
            return abort(403);
        }
        User::destroy($id);
        return redirect()->route('admin');
    }

    public function showProfile() {
        return view('perfil', ['user' => Auth::user()]);
    }
}