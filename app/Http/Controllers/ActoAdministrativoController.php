<?php

namespace App\Http\Controllers;

use App\Models\ActoAdministrativo;
use App\Models\DetallePromocion;
use App\Models\Grado;
use App\Models\Personal;
use App\Models\TipoActoAdministrativo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ActoAdministrativoController extends Controller
{
    public function create($id_personal)
    {
        $personal = Personal::with([
            'revista',
            'escalafonamientos.grado',
        ])
            ->where('eliminado', false)
            ->findOrFail($id_personal);

        $grados = Grado::where('eliminado', false)
            ->orderBy('id_grado')
            ->get();

        $tiposActos = TipoActoAdministrativo::where('eliminado', false)
            ->orderBy('tipo_acto_administrativo')
            ->get();

        $acto = new ActoAdministrativo();

        return view('acto_administrativo.create', compact(
            'personal',
            'grados',
            'tiposActos',
            'acto'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_personal' => 'required|exists:personals,id_personal',
            'id_tipo_acto_administrativo' => 'required|exists:tipo_acto_administrativos,id_tipo_acto_administrativo',
            'numero_instrumento' => 'required|string|max:30',
            'motivo_instrumento' => 'required|string|max:100',
            'fecha_instrumento' => 'required|date',
            'observacion' => 'nullable|string',
            'id_grado' => 'nullable|exists:grados,id_grado',
            'fecha_vigencia' => 'nullable|date',
        ], [
            'id_tipo_acto_administrativo.required' => 'Debe seleccionar el tipo de acto administrativo.',
            'numero_instrumento.required' => 'Debe ingresar el número o expediente del acto.',
            'motivo_instrumento.required' => 'Debe seleccionar el objeto del acto administrativo.',
            'fecha_instrumento.required' => 'Debe ingresar la fecha del acto administrativo.',
        ]);

        if ($request->motivo_instrumento === 'PROMOCION') {
            $request->validate([
                'id_grado' => 'required|exists:grados,id_grado',
                'fecha_vigencia' => 'required|date',
            ]);
        }

        DB::transaction(function () use ($request) {
            $acto = ActoAdministrativo::create([
                'id_tipo_acto_administrativo' => $request->id_tipo_acto_administrativo,
                'numero_instrumento' => $request->numero_instrumento,
                'motivo_instrumento' => $request->motivo_instrumento,
                'fecha_instrumento' => $request->fecha_instrumento,
                'observacion' => $request->observacion,
                'create_user_id' => Auth::id(),
            ]);

            $acto->personals()->attach($request->id_personal, [
                'eliminado' => false,
                'create_user_id' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($request->motivo_instrumento === 'PROMOCION') {
                DetallePromocion::create([
                    'id_acto_administrativo' => $acto->id_acto_administrativo,
                    'id_grado' => $request->id_grado,
                    'fecha_vigencia' => $request->fecha_vigencia,
                    'eliminado' => false,
                    'create_user_id' => Auth::id(),
                ]);
            }
        });

        return redirect()
            ->route('personal.show', $request->id_personal)
            ->with('success', 'Acto administrativo registrado correctamente.');
    }

    public function edit($id, $id_personal)
    {
        $personal = Personal::with([
            'revista',
            'escalafonamientos.grado',
        ])
            ->where('eliminado', false)
            ->findOrFail($id_personal);

        $acto = ActoAdministrativo::with([
            'tipoActoAdministrativo',
            'detallePromocion.grado',
        ])
            ->where('eliminado', false)
            ->findOrFail($id);

        $vinculo = DB::table('acto_administrativo_personal')
            ->where('id_acto_administrativo', $id)
            ->where('id_personal', $id_personal)
            ->where('eliminado', false)
            ->first();

        if (!$vinculo) {
            abort(404);
        }

        $grados = Grado::where('eliminado', false)
            ->orderBy('id_grado')
            ->get();

        $tiposActos = TipoActoAdministrativo::where('eliminado', false)
            ->orderBy('tipo_acto_administrativo')
            ->get();

        return view('acto_administrativo.edit', compact(
            'personal',
            'acto',
            'grados',
            'tiposActos',
            'vinculo'
        ));
    }

    public function update(Request $request, $id, $id_personal)
    {
        $request->validate([
            'id_tipo_acto_administrativo' => 'required|exists:tipo_acto_administrativos,id_tipo_acto_administrativo',
            'numero_instrumento' => 'required|string|max:30',
            'motivo_instrumento' => 'required|string|max:100',
            'fecha_instrumento' => 'required|date',
            'observacion' => 'nullable|string',
            'id_grado' => 'nullable|exists:grados,id_grado',
            'fecha_vigencia' => 'nullable|date',
        ]);

        if ($request->motivo_instrumento === 'PROMOCION') {
            $request->validate([
                'id_grado' => 'required|exists:grados,id_grado',
                'fecha_vigencia' => 'required|date',
            ]);
        }

        DB::transaction(function () use ($request, $id) {
            $acto = ActoAdministrativo::where('eliminado', false)
                ->findOrFail($id);

            $acto->update([
                'id_tipo_acto_administrativo' => $request->id_tipo_acto_administrativo,
                'numero_instrumento' => $request->numero_instrumento,
                'motivo_instrumento' => $request->motivo_instrumento,
                'fecha_instrumento' => $request->fecha_instrumento,
                'observacion' => $request->observacion,
                'update_user_id' => Auth::id(),
            ]);

            if ($request->motivo_instrumento === 'PROMOCION') {
                DetallePromocion::updateOrCreate(
                    ['id_acto_administrativo' => $acto->id_acto_administrativo],
                    [
                        'id_grado' => $request->id_grado,
                        'fecha_vigencia' => $request->fecha_vigencia,
                        'eliminado' => false,
                        'update_user_id' => Auth::id(),
                        'deleted_at' => null,
                    ]
                );
            } else {
                DetallePromocion::where('id_acto_administrativo', $acto->id_acto_administrativo)
                    ->update([
                        'eliminado' => true,
                        'delete_user_id' => Auth::id(),
                        'deleted_at' => now(),
                        'updated_at' => now(),
                    ]);
            }
        });

        return redirect()
            ->route('personal.show', $id_personal)
            ->with('success', 'Acto administrativo actualizado correctamente.');
    }

    public function destroy($id, $id_personal)
    {
        DB::transaction(function () use ($id, $id_personal) {
            DB::table('acto_administrativo_personal')
                ->where('id_acto_administrativo', $id)
                ->where('id_personal', $id_personal)
                ->where('eliminado', false)
                ->update([
                    'eliminado' => true,
                    'delete_user_id' => Auth::id(),
                    'deleted_at' => now(),
                    'updated_at' => now(),
                ]);

            $otrosVinculosActivos = DB::table('acto_administrativo_personal')
                ->where('id_acto_administrativo', $id)
                ->where('eliminado', false)
                ->exists();

            if (!$otrosVinculosActivos) {
                ActoAdministrativo::where('id_acto_administrativo', $id)
                    ->update([
                        'eliminado' => true,
                        'delete_user_id' => Auth::id(),
                        'deleted_at' => now(),
                        'updated_at' => now(),
                    ]);

                DetallePromocion::where('id_acto_administrativo', $id)
                    ->update([
                        'eliminado' => true,
                        'delete_user_id' => Auth::id(),
                        'deleted_at' => now(),
                        'updated_at' => now(),
                    ]);
            }
        });

        return redirect()
            ->route('personal.show', $id_personal)
            ->with('success', 'Acto administrativo dado de baja correctamente.');
    }
}