<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoActoAdministrativo extends Model
{
    use HasFactory;

    protected $table = 'tipo_acto_administrativos';

    protected $primaryKey = 'id_tipo_acto_administrativo';

    protected $fillable = [
        'tipo_acto_administrativo',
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

    public function actosAdministrativos()
    {
        return $this->hasMany(
            ActoAdministrativo::class,
            'id_tipo_acto_administrativo',
            'id_tipo_acto_administrativo'
        );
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

    public function scopeNoEliminados($query)
    {
        return $query->where('tipo_acto_administrativos.eliminado', false);
    }
}