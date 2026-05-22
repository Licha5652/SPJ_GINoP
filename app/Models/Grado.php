<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Grado extends Model
{
    use HasFactory;

    protected $table = 'grados';
    protected $primaryKey = 'id_grado';

    protected $fillable = [
        'grado',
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

    public function detallesPromocion()
    {
        return $this->hasMany(
            DetallePromocion::class,
            'id_grado',
            'id_grado'
        );
    }

    public function escalafonamientos()
    {
        return $this->hasMany(Escalafonamiento::class, 'id_grado', 'id_grado');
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
