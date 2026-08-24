<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function save_cart(Request $request)
    {
        $productId = $request->productid_hidden;
        $quantity = $request->qty;

        $product = DB::table('tbl_product')->where('product_id', $productId)->first();

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['qty'] += $quantity;
        } else {
            $cart[$productId] = [
                'id' => $product->product_id,
                'name' => $product->product_name,
                'price' => $product->product_price,
                'image' => $product->product_image,
                'qty' => $quantity
            ];
        }

       session()->put('cart', $cart);

    // Chuyển hướng sang trang giỏ hàng
    return redirect()->to('/gio-hang');
    }

    // Hiển thị trang giỏ hàng
    // Hiển thị trang giỏ hàng
public function show_cart()
{
    $cate_product = DB::table('tbl_category_product')->where('category_status', '1')->get();
    $brand_product = DB::table('tbl_brand')->where('brand_status', '1')->get();

    return view('pages.cart.show_cart')
        ->with('category', $cate_product)
        ->with('brand', $brand_product);
}

    // Xóa 1 sản phẩm khỏi giỏ hàng
    public function delete_to_cart($id)
    {
        $cart = session()->get('cart');
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('message', 'Đã xóa sản phẩm khỏi giỏ hàng!');
    }

    // Cập nhật số lượng sản phẩm
    public function update_cart_quantity(Request $request)
    {
        $cart = session()->get('cart');
        if (isset($cart[$request->id])) {
            $cart[$request->id]['qty'] = $request->quantity;
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('message', 'Cập nhật giỏ hàng thành công!');
    }
}
