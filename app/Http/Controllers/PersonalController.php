<?php

namespace App\Http\Controllers;

use App\Models\Personal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PersonalController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:personal.index')->only(['index']);
        $this->middleware('permission:personal.create')->only(['create']);
        $this->middleware('permission:personal.store')->only(['store']);
        $this->middleware('permission:personal.show')->only(['show']);
        $this->middleware('permission:personal.edit')->only(['edit']);
        $this->middleware('permission:personal.update')->only(['update']);
        $this->middleware('permission:personal.destroy')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $busqueda = trim($request->get('busqueda'));
        $personales = collect();

        if ($busqueda !== null && $busqueda !== '') {
            $personales = Personal::query()
                ->where('eliminado', false)
                ->where(function ($q) use ($busqueda) {
                    $q->where('apellido', 'ILIKE', "%{$busqueda}%")
                        ->orWhere('nombre', 'ILIKE', "%{$busqueda}%")
                        ->orWhere('dni', 'ILIKE', "%{$busqueda}%");
                })
                ->orderBy('apellido')
                ->orderBy('nombre')
                ->get();
        }

        return view('personal.index', compact('personales', 'busqueda'));
    }

    public function create()
    {
        return view('personal.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rulesStore(), $this->messages());

        DB::beginTransaction();

        try {
            $data = $validated;

            if ($request->hasFile('foto')) {
                $data['foto'] = $request->file('foto')->store('personal/fotos', 'public');
            }

            $data['eliminado'] = false;
            $data['create_user_id'] = Auth::id();
            $data['update_user_id'] = null;
            $data['delete_user_id'] = null;
            $data['deleted_at'] = null;

            Personal::create($data);

            DB::commit();

            return redirect()
                ->route('personal.index')
                ->with('success', 'Personal registrado correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Ocurrió un error al guardar el registro.');
        }
    }
    // Show Anterior, modificado el 18-05-26
    /* public function show($id)
    {
        $personal = Personal::with(['familiares' => function ($query) {
            $query->where('eliminado', false)
                ->orderBy('apellido')
                ->orderBy('nombre');
        }])
            ->where('eliminado', false)
            ->findOrFail($id);

        return view('personal.show', compact('personal'));
    } */
    public function show($id)
    {
        $personal = Personal::with([
            'revista',
            'gradoActual.grado',
            'familiares',
            'actosAdministrativos.tipoActoAdministrativo',
            'actosAdministrativos.detallePromocion.grado',
        ])
            ->where('personals.eliminado', false)
            ->findOrFail($id);
        return view('personal.show', compact('personal'));
    }

    public function edit($id)
    {
        $personal = Personal::where('eliminado', false)->findOrFail($id);

        return view('personal.edit', compact('personal'));
    }

    public function update(Request $request, $id)
    {
        $personal = Personal::where('eliminado', false)->findOrFail($id);

        $validated = $request->validate($this->rulesUpdate($id), $this->messages());

        DB::beginTransaction();

        try {
            $data = $validated;

            if ($request->hasFile('foto')) {
                $data['foto'] = $request->file('foto')->store('personal/fotos', 'public');
            }

            $data['update_user_id'] = Auth::id();

            $personal->update($data);

            DB::commit();

            return redirect()
                ->route('personal.show', $personal->id_personal)
                ->with('success', 'Personal actualizado correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Ocurrió un error al actualizar el registro.');
        }
    }

    public function destroy($id)
    {
        $personal = Personal::where('eliminado', false)->findOrFail($id);

        DB::beginTransaction();

        try {
            $personal->update([
                'eliminado'      => true,
                'delete_user_id' => Auth::id(),
                'deleted_at'     => now(),
            ]);

            DB::commit();

            return redirect()
                ->route('personal.index')
                ->with('success', 'Personal eliminado correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'No se pudo eliminar el registro.');
        }
    }

    private function rulesStore()
    {
        return [
            'dni'          => ['required', 'digits_between:7,10', 'unique:personals,dni'],
            'apellido'     => ['required', 'string', 'max:30'],
            'nombre'       => ['required', 'string', 'max:100'],
            'fecha_nac'    => ['required', 'date', 'before:today'],
            'domicilio'    => ['required', 'string', 'max:200'],
            'estado_civil' => ['nullable', 'string', 'max:30'],
            'grupo_san'    => ['nullable', 'string', 'max:10'],
            'profesion'    => ['nullable', 'string', 'max:30'],
            'telefono'     => ['nullable', 'string', 'max:30'],
            'correo'       => ['nullable', 'email', 'max:100'],
            'foto'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function rulesUpdate($id)
    {
        return [
            'dni'          => ['required', 'digits_between:7,10', Rule::unique('personals', 'dni')->ignore($id, 'id_personal')],
            'apellido'     => ['required', 'string', 'max:30'],
            'nombre'       => ['required', 'string', 'max:100'],
            'fecha_nac'    => ['required', 'date', 'before:today'],
            'domicilio'    => ['required', 'string', 'max:200'],
            'estado_civil' => ['nullable', 'string', 'max:30'],
            'grupo_san'    => ['nullable', 'string', 'max:10'],
            'profesion'    => ['nullable', 'string', 'max:30'],
            'telefono'     => ['nullable', 'string', 'max:30'],
            'correo'       => ['nullable', 'email', 'max:100'],
            'foto'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function messages()
    {
        return [
            'dni.required' => 'El DNI es obligatorio.',
            'dni.digits_between' => 'El DNI debe tener entre 7 y 10 dígitos.',
            'dni.unique' => 'El DNI ya se encuentra registrado.',
            'apellido.required' => 'El apellido es obligatorio.',
            'nombre.required' => 'El nombre es obligatorio.',
            'fecha_nac.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nac.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
            'domicilio.required' => 'El domicilio es obligatorio.',
            'correo.email' => 'El correo debe tener un formato válido.',
            'foto.image' => 'El archivo debe ser una imagen.',
            'foto.mimes' => 'La foto debe ser JPG, JPEG, PNG o WEBP.',
            'foto.max' => 'La foto no debe superar los 2 MB.',
        ];
    }
    public function fichaPdf($id)
    {
        $personal = Personal::with(['familiares'])
            ->findOrFail($id);

        return view('personal.pdf.ficha_institucional', compact('personal'));
    }
}
