<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NguyenThienNam extends Model
{
    protected $table = 'sinhvien';

    protected $fillable = [
        'ten_sinh_vien'
    ];

    public function diems()
    {
        return $this->hasMany(Diem::class, 'sinh_vien_id');
    }
}