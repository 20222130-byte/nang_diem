<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diem extends Model
{
    protected $table = 'diem';

    protected $fillable = [
        'sinh_vien_id',
        'diem_chuyen_can',
        'diem_giua_ky'
    ];

    public function sinhvien()
    {
        return $this->belongsTo(NguyenThienNam::class, 'sinh_vien_id');
    }
}