<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $fillable = [
        'category_id',
        'sub_category_id',
        'employee_id',
        'brand',
        'model',
        'serial_number',
        'specs',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class);
    }
}
