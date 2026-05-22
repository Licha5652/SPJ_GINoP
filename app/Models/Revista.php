<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Revista extends Model
{
    use HasFactory;

    protected $table = 'revistas';
    protected $primaryKey = 'id_revista';

    protected $fillable = [
        'id_personal',
        'legajo',
        'credencial',
        'fecha_ingreso',
        'eliminado',
        'create_user_id',
        'update_user_id',
        'delete_user_id',
        'deleted_at',
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
        'eliminado' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    public function personal()
    {
        return $this->belongsTo(Personal::class, 'id_personal', 'id_personal');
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