<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Liên kết với bảng Category (1 Sản phẩm thuộc 1 Danh mục)
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // Liên kết với bảng Brand (1 Sản phẩm thuộc 1 Thương hiệu)
    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }
}
