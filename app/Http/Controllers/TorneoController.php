<?php

namespace App\Http\Controllers;

use App\Models\Torneo;
use App\Models\Resultado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TorneoController extends Controller
{
    /**
     * Muestra la pestaña de Torneos.
     */
    public function index()
    {
        $torneos = Torneo::all(); 
        return view('torneos', compact('torneos'));
    }

    /**
     * Muestra la pestaña de Resultados.
     */
    public function resultados()
    {
        $resultados = Resultado::all();
        // Usamos 'estatus' para coincidir con tu modelo
        $torneosFinalizados = Torneo::where('estatus', 'finalizado')->get();
        
        return view('resultados', compact('resultados', 'torneosFinalizados'));
    }

    /**
     * Guarda un nuevo torneo.
     */
    public function store(Request $request)
    {
        // Verificación de Admin (Asegúrate de tener esta función en tu User.php)
        if (!Auth::user()->isAdmin()) { 
            return abort(403, 'No tienes permiso.'); 
        }

        $request->validate([
            'nombre'      => 'required|string|max:255',
            'equipo'      => 'required|string|max:255',
            'juego'       => 'required|string|max:255',
            'fecha'       => 'required|date',
            'descripcion' => 'nullable|string',
        ]);

        // Usamos 'estatus' para que coincida con tu $fillable en Torneo.php
        Torneo::create([
            'nombre'      => $request->nombre,
            'equipo'      => $request->equipo,
            'juego'       => $request->juego,
            'fecha'       => $request->fecha,
            'descripcion' => $request->descripcion, 
            'estatus'     => 'activo' 
        ]);

        return redirect()->route('torneos')->with('success', '¡Torneo creado!');
    }

    /**
     * Cambia el estatus del torneo a finalizado.
     */
    public function finalizar($id)
    {
        if (!Auth::user()->isAdmin()) { return abort(403); }

        $torneo = Torneo::findOrFail($id);
        // Actualizamos usando 'estatus'
        $torneo->update(['estatus' => 'finalizado']);

        return redirect()->route('resultados')->with('info', 'Torneo finalizado. Ahora registra los lugares.');
    }

    /**
     * Guarda un nuevo resultado de torneo.
     */
    public function storeResultado(Request $request)
{
    if (!Auth::user()->isAdmin()) { 
        return abort(403); 
    }

    // Los nombres aquí deben coincidir con los "name" de tu modal en el HTML
    $request->validate([
        'torneo_nombre' => 'required|string',
        'juego'         => 'required|string',
        'primero'       => 'required|string',
        'segundo'       => 'required|string',
        'tercero'       => 'nullable|string',
        'premio'        => 'nullable|string',
    ]);

    // Al usar $request->all(), Laravel buscará los campos del fillable
    Resultado::create($request->all());

    return redirect()->route('resultados')->with('success', '¡Resultado publicado en el sistema!');
}

    /**
     * Eliminar un torneo.
     */
    public function destroy($id)
    {
        if (!Auth::user()->isAdmin()) { return abort(403); }
        
        $torneo = Torneo::findOrFail($id);
        $torneo->delete();

        return redirect()->route('torneos')->with('success', 'Torneo eliminado.');
    }
}