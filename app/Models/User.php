<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Base;

class User extends Base
{
    use HasFactory;
    protected $fillable = ['name', 'email', 'password', 'whatsapp'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }
    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
