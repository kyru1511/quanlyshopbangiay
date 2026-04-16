<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    // Khai báo các cột được phép lưu tự động
    protected $fillable = ['name', 'slug'];
}