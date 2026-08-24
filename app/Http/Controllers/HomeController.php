<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

class HomeController extends Controller
{
   public function index(){
    // 1. Lấy danh mục
    $cate_product = DB::table('tbl_category_product')->orderBy('category_id', 'desc')->get();
    
    // 2. Lấy thương hiệu
    $brand_product = DB::table('tbl_brand')->orderBy('brand_id', 'desc')->get(); 

    // 3. Lấy sản phẩm hiển thị ra trang chủ (JOIN bảng danh mục & thương hiệu)
    $all_product = DB::table('tbl_product')
        ->join('tbl_category_product', 'tbl_category_product.category_id', '=', 'tbl_product.category_id')
        ->join('tbl_brand', 'tbl_brand.brand_id', '=', 'tbl_product.brand_id')
        ->where('tbl_product.product_status', '1') // Lọc sản phẩm đang bật hiển thị (hoặc '0' tùy theo CSDL của bạn)
        ->orderBy('tbl_product.product_id', 'desc')
        ->limit(6)
        ->get();

    return view('pages.home')
        ->with('category', $cate_product)
        ->with('brand', $brand_product)
        ->with('all_product', $all_product);
}
}
