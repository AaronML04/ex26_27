<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Category extends Model
{
    protected $fillable = ['name'];

    protected $hidden = ['id'];

    public function users()
    {
        return $this->hasMany(User::class);  // 1:N  CORRECCIO: M:N belongsToMany
    }
}
