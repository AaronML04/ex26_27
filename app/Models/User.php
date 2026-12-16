<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Role;
use App\Models\Comment;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'dni',
        'phone',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'id',
        'password',
        'remember_token',
    ];

    // Eloquent asocia firstName con first_name y lastName con last_name.
    // Estos cambios se aplican al registrar, actualizar o cargar usuarios desde los seeders.
    protected function firstName(): Attribute
    {
        return Attribute::make(set: fn($value) => mb_strtoupper($value));
    }

    protected function lastName(): Attribute
    {
        return Attribute::make(set: fn($value) => mb_strtoupper($value));
    }

    protected function email(): Attribute
    {
        return Attribute::make(set: fn($value) => mb_strtolower($value));
    }

    protected function casts(): array
    {
        return [
            // El controlador entrega la contraseña y Laravel guarda su hash.
            'password' => 'hashed',
        ];
    }

    // Relacions entre taules:
    public function role()
    {
        return $this->belongsTo(Role::class);  // N:1
    }

    public function categories()
    {
        return $this->hasMany(Category::class);  // 1:N
    }

    // Mètodes per comprovar rols
    public function isAdmin(): bool
    {
        return $this->role_id == Role::where('name', 'admin')->value('id');
    }
}
