<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Incidencia extends Model
{
    protected $fillable = ['description', 'status', 'priority', 'user_id', 'category_id'];

    protected $hidden = ['id'];



    public function incidencia_users()  // CORRECCIO: le podrias llamar simplemente 'users'
    {
        return $this->hasMany(User::class);  // 1:N
    }

    public function incidencia_categories()  // CORRECCIO: le podrias llamar simplemente 'categories'
    {
        return $this->hasMany(Category::class);  // 1:N
    }
}
