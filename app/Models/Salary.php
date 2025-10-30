<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    protected $fillable = [
        'employee_id',
        'periode_gaji',
        'gaji_pokok',
        'tunjangan',
        'potongan',
        'total_gaji',
        'keterangan',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
