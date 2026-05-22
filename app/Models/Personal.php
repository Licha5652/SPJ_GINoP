<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Personal extends Model
{
    use HasFactory;

    protected $table = 'personals';
    protected $primaryKey = 'id_personal';

    protected $fillable = [
        'dni',
        'apellido',
        'nombre',
        'fecha_nac',
        'domicilio',
        'estado_civil',
        'grupo_san',
        'profesion',
        'telefono',
        'correo',
        'foto',
        'eliminado',
        'create_user_id',
        'update_user_id',
        'delete_user_id',
        'deleted_at',
    ];

    protected $casts = [
        'fecha_nac' => 'date',
        'eliminado' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'id_personal', 'id_personal');
    }
    //  relacion anterior, cambiado el 18-05-26
    /* public function familiares()
    {
        return $this->hasMany(Familiar::class, 'id_personal', 'id_personal')
            ->where('eliminado', false);
    }

    public function familiaresTodos()
    {
        return $this->hasMany(Familiar::class, 'id_personal', 'id_personal');
    } */
    public function familiares()
    {
        return $this->belongsToMany(
            Familiar::class,
            'familiar_personal',
            'id_personal',
            'id_familiar'
        )
            ->withPivot([
                'id_familiar_personal',
                'parentesco',
                'eliminado',
                'create_user_id',
                'update_user_id',
                'delete_user_id',
                'deleted_at'
            ])
            ->withTimestamps()
            ->wherePivot('eliminado', false)
            ->where('familiars.eliminado', false);
    }

    public function actosAdministrativos()
    {
        return $this->belongsToMany(
            ActoAdministrativo::class,
            'acto_administrativo_personal',
            'id_personal',
            'id_acto_administrativo'
        )
            ->withPivot([
                'id_acto_administrativo_personal',
                'eliminado',
                'create_user_id',
                'update_user_id',
                'delete_user_id',
                'deleted_at',
            ])
            ->withTimestamps()
            ->wherePivot('eliminado', false)
            ->where('acto_administrativos.eliminado', false)
            ->orderByDesc('acto_administrativos.fecha_instrumento');
    }

    public function revista()
    {
        return $this->hasOne(Revista::class, 'id_personal', 'id_personal');
    }
    //relación anterior, se cambio el 18-05-26 
    /* public function actosAdministrativos()
    {
        return $this->hasMany(ActoAdministrativo::class, 'id_personal', 'id_personal');
    } */

    public function escalafonamientos()
    {
        return $this->hasMany(Escalafonamiento::class, 'id_personal', 'id_personal');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'create_user_id', 'id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'update_user_id', 'id');
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'delete_user_id', 'id');
    }

    public function getNombreCompletoAttribute()
    {
        return trim($this->apellido . ', ' . $this->nombre);
    }

    public function scopeNoEliminados($query)
    {
        return $query->where('eliminado', false);
    }
    public function setApellidoAttribute($value)
    {
        $this->attributes['apellido'] = mb_strtoupper(trim($value), 'UTF-8');
    }

    public function setNombreAttribute($value)
    {
        $this->attributes['nombre'] = mb_strtoupper(trim($value), 'UTF-8');
    }
    public function gradoActual()
    {
        return $this->hasOne(Escalafonamiento::class, 'id_personal', 'id_personal')
            ->where('escalafonamientos.eliminado', false)
            ->orderByDesc('fecha_vigencia_desde');
    }
}
