<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderDetail;
class CartController extends Controller
{
    // 1. Hiển thị trang giỏ hàng
    public function index()
    {
        // Lấy dữ liệu giỏ hàng từ Session, nếu chưa có thì trả về mảng rỗng []
        $cart = session()->get('cart', []);
        return view('frontend.cart', compact('cart'));
    }

    // 2. Thêm sản phẩm vào giỏ
    public function add($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        // Nếu sản phẩm đã có trong giỏ, tăng số lượng lên 1
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            // Nếu chưa có, thêm mới vào mảng giỏ hàng
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        // Lưu ngược lại mảng $cart vào trong Session
        session()->put('cart', $cart);
        
        return redirect()->route('cart.index')->with('success', 'Đã thêm sản phẩm vào giỏ hàng!');
    }

    // 3. Xóa sản phẩm khỏi giỏ
    public function remove($id)
    {
        $cart = session()->get('cart');
        if(isset($cart[$id])) {
            unset($cart[$id]); // Xóa phần tử khỏi mảng
            session()->put('cart', $cart); // Cập nhật lại Session
        }
        return redirect()->route('cart.index')->with('success', 'Đã xóa sản phẩm khỏi giỏ!');
    }
    // 4. Hiển thị trang Thanh toán (Điền thông tin)
    public function checkout()
    {
        $cart = session()->get('cart', []);
        if(empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống!');
        }
        return view('frontend.checkout', compact('cart'));
    }

    // 5. Xử lý lưu đơn hàng vào Database
    public function placeOrder(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ]);

        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Tạo Đơn hàng mới
        $order = Order::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'note' => $request->note,
            'total_price' => $total,
            'status' => 0
        ]);

        // Lưu chi tiết từng sản phẩm trong đơn
        foreach($cart as $id => $item) {
            OrderDetail::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ]);
        }

        // Đặt hàng xong thì xóa giỏ hàng
        session()->forget('cart');

        return redirect()->route('home')->with('success', 'Đặt hàng thành công! Chúng tôi sẽ liên hệ sớm nhất.');
    }
}