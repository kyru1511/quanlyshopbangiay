<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    // Hàm hiển thị danh sách thương hiệu
    public function index() {
        $brands = Brand::all();
        return view('admin.brand.index', compact('brands'));
    }

    // Hàm hiển thị form thêm mới
    public function create() {
        return view('admin.brand.create');
    }

    // Hàm xử lý lưu vào database
    public function store(Request $request) {
        $request->validate([
            'name' => 'required|unique:brands'
        ]);
        
        Brand::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);
        
        return redirect()->route('admin.brands.index')->with('success', 'Thêm thương hiệu thành công!');
    }

    // Hàm xử lý xóa
    public function destroy($id) {
        Brand::find($id)->delete();
        return back()->with('success', 'Đã xóa thương hiệu!');
    }
}