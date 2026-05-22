<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetallePromocion extends Model
{
    use HasFactory;

    protected $table = 'detalle_promocions';
    protected $primaryKey = 'id_acto_administrativo';
    public $incrementing = false;
    protected $keyType = 'int';
    
    protected $fillable = [
        'id_acto_administrativo',
        'id_grado',
        'fecha_vigencia',
        'eliminado',
        'create_user_id',
        'update_user_id',
        'delete_user_id',
        'deleted_at',
    ];

    protected $casts = [
        'fecha_vigencia' => 'date',
        'eliminado' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    public function actoAdministrativo()
    {
        return $this->belongsTo(ActoAdministrativo::class, 'id_acto_administrativo', 'id_acto_administrativo');
    }

    public function grado()
    {
        return $this->belongsTo(Grado::class, 'id_grado', 'id_grado');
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
        return $query->where('eliminado', false);
    }
}
