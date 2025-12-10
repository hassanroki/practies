<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    // Protected
    protected $fillable = [
        'name',
    ];

    // Many to Many Relationship
    public function users()
    {
        return $this->belongsToMany(User::class, 'role_users');
    }
}
