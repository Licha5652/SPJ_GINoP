<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Escalafonamiento extends Model
{
    use HasFactory;

    protected $table = 'escalafonamientos';
    protected $primaryKey = 'id_escalafonamiento';

    protected $fillable = [
        'id_personal',
        'id_escalafon',
        'id_subescalafon',
        'id_sit_revista',
        'id_grado',
        'fecha_vigencia_desde',
        'fecha_vigencia_hasta',
        'eliminado',
        'create_user_id',
        'update_user_id',
        'delete_user_id',
        'deleted_at',
    ];

    protected $casts = [
        'fecha_vigencia_desde' => 'date',
        'fecha_vigencia_hasta' => 'date',
        'eliminado' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    public function personal()
    {
        return $this->belongsTo(Personal::class, 'id_personal', 'id_personal');
    }

    public function escalafon()
    {
        return $this->belongsTo(Escalafon::class, 'id_escalafon', 'id_escalafon');
    }

    public function subescalafon()
    {
        return $this->belongsTo(Subescalafon::class, 'id_subescalafon', 'id_subescalafon');
    }

    public function situacionRevista()
    {
        return $this->belongsTo(SituacionRevista::class, 'id_sit_revista', 'id_sit_revista');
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

    public function scopeVigentes($query)
    {
        return $query->whereNull('fecha_vigencia_hasta');
    }
}