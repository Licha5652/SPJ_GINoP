<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ActoAdministrativo extends Model
{
    use HasFactory;

    protected $table = 'acto_administrativos';

    protected $primaryKey = 'id_acto_administrativo';

    protected $fillable = [
        'id_tipo_acto_administrativo',
        'numero_instrumento',
        'motivo_instrumento',
        'fecha_instrumento',
        'observacion',
        'eliminado',
        'create_user_id',
        'update_user_id',
        'delete_user_id',
        'deleted_at',
    ];

    protected $casts = [
        'fecha_instrumento' => 'date',
        'eliminado' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    public function tipoActoAdministrativo()
    {
        return $this->belongsTo(
            TipoActoAdministrativo::class,
            'id_tipo_acto_administrativo',
            'id_tipo_acto_administrativo'
        );
    }

    public function personals()
    {
        return $this->belongsToMany(
            Personal::class,
            'acto_administrativo_personal',
            'id_acto_administrativo',
            'id_personal'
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
            ->where('personals.eliminado', false);
    }

    public function detallePromocion()
    {
        return $this->hasOne(
            DetallePromocion::class,
            'id_acto_administrativo',
            'id_acto_administrativo'
        )->where('detalle_promocions.eliminado', false);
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
        return $query->where('acto_administrativos.eliminado', false);
    }
}