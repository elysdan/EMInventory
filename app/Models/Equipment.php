<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $fillable = [
        'category_id',
        'sub_category_id',
        'employee_id',
        'department_id',
        'brand',
        'model',
        'serial_number',
        'bien_nacional',
        'status',
        'processor',
        'ram',
        'hard_drive',
        'mac_address',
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

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function getFullBienNacionalAttribute()
    {
        if (empty($this->bien_nacional) || strtolower($this->bien_nacional) === 'no posee') {
            return $this->bien_nacional ?: 'No posee';
        }

        $code = '';
        $suffix = '';

        if ($this->employee_id && $this->employee && $this->employee->department) {
            $code = $this->employee->department->code;
        } elseif ($this->department_id && $this->department) {
            $code = $this->department->code;
            if ($this->status === 'Inventario') {
                $suffix = 'I';
            } elseif ($this->status === 'Dañado') {
                $suffix = 'D';
            } elseif ($this->status === 'Reparado') {
                $suffix = 'R';
            }
        }

        if (empty($code)) {
            return $this->bien_nacional;
        }

        return "{$this->bien_nacional}-{$code}{$suffix}";
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class);
    }
}
