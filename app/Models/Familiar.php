<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Familiar extends Model
{
    use HasFactory;

    protected $table = 'familiars';
    protected $primaryKey = 'id_familiar';

    protected $fillable = [
        'id_personal',
        'dni',
        'apellido',
        'nombre',        
        'eliminado',
        'create_user_id',
        'update_user_id',
        'delete_user_id',
        'deleted_at',
    ];

    protected $casts = [
        'eliminado' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    //relación anterior, cambio 18-05-26
    /* public function personal()
    {
        return $this->belongsTo(Personal::class, 'id_personal', 'id_personal');
    } */
    public function personals()
    {
        return $this->belongsToMany(
            Personal::class,
            'familiar_personal',
            'id_familiar',
            'id_personal'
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
            ->wherePivot('eliminado', false);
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
}
