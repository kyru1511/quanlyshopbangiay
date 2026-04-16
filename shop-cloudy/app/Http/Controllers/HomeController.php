<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Slider;

class HomeController extends Controller
{
    // 1. Hàm hiển thị Trang chủ
    public function index()
    {
        // Lấy danh sách Slider
        $sliders = Slider::where('status', 1)->orderBy('id', 'desc')->get();

        // Lấy danh sách Sản phẩm
        $products = Product::with(['category', 'brand'])
                            ->where('status', 1)
                            ->orderBy('id', 'desc')
                            ->get();

        return view('frontend.home', compact('products', 'sliders'));
    }

    // 2. Hàm hiển thị Trang chi tiết sản phẩm
    public function show($id)
    {
        // Tìm sản phẩm theo ID (lấy kèm tên Danh mục và Thương hiệu)
        $product = Product::with(['category', 'brand'])->findOrFail($id);

        // Lấy thêm 4 sản phẩm "Cùng danh mục" để gợi ý
        $relatedProducts = Product::where('category_id', $product->category_id)
                                  ->where('id', '!=', $id) // Không lấy lại sản phẩm đang xem
                                  ->where('status', 1)
                                  ->take(4)
                                  ->get();

        return view('frontend.detail', compact('product', 'relatedProducts'));
    }
}