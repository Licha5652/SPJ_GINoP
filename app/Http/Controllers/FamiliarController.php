<?php

namespace App\Http\Controllers;

use App\Models\Familiar;
use App\Models\Personal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FamiliarController extends Controller
{
    public function index()
    {
        $familiares = Familiar::where('eliminado', false)
            ->orderBy('apellido')
            ->orderBy('nombre')
            ->get();

        return view('familiar.index', compact('familiares'));
    }

    public function create($id_personal)
    {
        $personal = Personal::findOrFail($id_personal);

        $familiar = new Familiar();

        return view('familiar.create', compact('personal', 'familiar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_personal' => 'required|exists:personals,id_personal',
            'dni' => 'required|string|max:10',
            'apellido' => 'required|string|max:30',
            'nombre' => 'required|string|max:100',
            'fecha_nac' => 'nullable|date',
            'parentesco' => 'required|string|max:30',
        ]);

        DB::transaction(function () use ($request) {

            $familiar = Familiar::create([
                'id_personal' => $request->id_personal, // solo entero, sin FK
                'dni' => $request->dni,
                'apellido' => $request->apellido,
                'nombre' => $request->nombre,
                'fecha_nac' => $request->fecha_nac,
                'create_user_id' => Auth::id(),
            ]);

            $familiar->personals()->attach($request->id_personal, [
                'parentesco' => $request->parentesco,
                'eliminado' => false,
                'create_user_id' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('personal.show', $request->id_personal)
            ->with('success', 'Familiar registrado correctamente.');
    }

    public function show($id, $id_personal = null)
    {
        $familiar = Familiar::where('eliminado', false)
            ->findOrFail($id);

        if ($id_personal) {
            $personal = Personal::findOrFail($id_personal);
        } else {
            $personal = $familiar->personals()
                ->wherePivot('eliminado', false)
                ->first();
        }

        if (!$personal) {
            abort(404);
        }

        $vinculo = DB::table('familiar_personal')
            ->where('id_familiar', $familiar->id_familiar)
            ->where('id_personal', $personal->id_personal)
            ->where('eliminado', false)
            ->first();

        return view('familiar.show', compact('familiar', 'personal', 'vinculo'));
    }
    public function edit($id, $id_personal)
    {
        $personal = Personal::findOrFail($id_personal);

        $familiar = Familiar::where('eliminado', false)
            ->findOrFail($id);

        $vinculo = DB::table('familiar_personal')
            ->where('id_familiar', $id)
            ->where('id_personal', $id_personal)
            ->where('eliminado', false)
            ->first();

        if (!$vinculo) {
            abort(404);
        }

        return view('familiar.edit', compact('personal', 'familiar', 'vinculo'));
    }

    public function update(Request $request, $id, $id_personal)
    {
        $request->validate([
            'dni' => 'required|string|max:10',
            'apellido' => 'required|string|max:30',
            'nombre' => 'required|string|max:100',
            'fecha_nac' => 'nullable|date',
            'parentesco' => 'required|string|max:30',
        ]);

        DB::transaction(function () use ($request, $id, $id_personal) {

            $familiar = Familiar::where('eliminado', false)
                ->findOrFail($id);

            $familiar->update([
                'dni' => $request->dni,
                'apellido' => $request->apellido,
                'nombre' => $request->nombre,
                'fecha_nac' => $request->fecha_nac,
                'update_user_id' => Auth::id(),
            ]);

            DB::table('familiar_personal')
                ->where('id_familiar', $id)
                ->where('id_personal', $id_personal)
                ->where('eliminado', false)
                ->update([
                    'parentesco' => $request->parentesco,
                    'update_user_id' => Auth::id(),
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('personal.show', $id_personal)
            ->with('success', 'Familiar actualizado correctamente.');
    }

    public function destroy($id, $id_personal)
    {
        DB::transaction(function () use ($id, $id_personal) {

            DB::table('familiar_personal')
                ->where('id_familiar', $id)
                ->where('id_personal', $id_personal)
                ->where('eliminado', false)
                ->update([
                    'eliminado' => true,
                    'delete_user_id' => Auth::id(),
                    'deleted_at' => now(),
                    'updated_at' => now(),
                ]);

            $otrosVinculosActivos = DB::table('familiar_personal')
                ->where('id_familiar', $id)
                ->where('eliminado', false)
                ->exists();

            if (!$otrosVinculosActivos) {
                Familiar::where('id_familiar', $id)->update([
                    'eliminado' => true,
                    'delete_user_id' => Auth::id(),
                    'deleted_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('personal.show', $id_personal)
            ->with('success', 'Familiar eliminado correctamente.');
    }
}
