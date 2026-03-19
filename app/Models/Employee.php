<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = ['name', 'ci', 'department_id'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function equipment()
    {
        return $this->hasMany(Equipment::class);
    }
}
