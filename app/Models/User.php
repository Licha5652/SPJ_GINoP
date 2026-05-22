<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $table = 'users';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id_personal',
        'username',
        'password',
        'activo',
        'eliminado',
        'create_user_id',
        'update_user_id',
        'delete_user_id',
        'deleted_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'activo' => 'boolean',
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

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}