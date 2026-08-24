@extends('layout')
@section('content')

<section id="cart_items">
    <div class="container-fluid">
        <div class="breadcrumbs">
            <ol class="breadcrumb" style="margin-bottom: 20px;">
              <li><a href="{{ URL::to('/') }}">Trang chủ</a></li>
              <li class="active">Giỏ hàng của bạn</li>
            </ol>
        </div>

        @if(session()->has('message'))
            <div class="alert alert-success">
                {{ session()->get('message') }}
            </div>
        @endif

        <div class="table-responsive cart_info">
            <table class="table table-condensed" style="border: 1px solid #E6E4DF;">
                <thead>
                    <tr class="cart_menu" style="background: #FE980F; color: #fff;">
                        <td class="image">Hình ảnh</td>
                        <td class="description">Tên sản phẩm</td>
                        <td class="price">Giá sản phẩm</td>
                        <td class="quantity">Số lượng</td>
                        <td class="total">Tổng tiền</td>
                        <td>Thao tác</td>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @if(session('cart'))
                        @foreach(session('cart') as $id => $details)
                            @php 
                                $subtotal = $details['price'] * $details['qty'];
                                $total += $subtotal;
                            @endphp
                            <tr>
                                <td class="cart_product">
                                    <img src="{{ asset('public/uploads/product/'.$details['image']) }}" width="80" alt="{{ $details['name'] }}">
                                </td>
                                <td class="cart_description">
                                    <h4><a href="" style="color: #363636;">{{ $details['name'] }}</a></h4>
                                </td>
                                <td class="cart_price">
                                    <p style="margin: 0;">{{ number_format($details['price']) }} VNĐ</p>
                                </td>
                                <td class="cart_quantity">
                                    <form action="{{ URL::to('/update-cart-quantity') }}" method="POST" style="display: flex; gap: 5px;">
                                        {{ csrf_field() }}
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        <input class="cart_quantity_input" type="number" name="quantity" value="{{ $details['qty'] }}" min="1" style="width: 60px; text-align: center;">
                                        <button type="submit" class="btn btn-default btn-sm">Cập nhật</button>
                                    </form>
                                </td>
                                <td class="cart_total">
                                    <p class="cart_total_price" style="color: #FE980F; font-weight: bold; margin: 0;">
                                        {{ number_format($subtotal) }} VNĐ
                                    </p>
                                </td>
                                <td class="cart_delete">
                                    <a class="cart_quantity_delete" href="{{ URL::to('/delete-to-cart/'.$id) }}" style="background: #e67e22; color: #fff; padding: 5px 10px; border-radius: 3px; text-decoration: none;">
                                        <i class="fa fa-times"></i> Xóa
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="text-center" style="padding: 30px;">
                                <h4>Giỏ hàng của bạn đang trống!</h4>
                                <a href="{{ URL::to('/') }}" class="btn btn-warning" style="margin-top: 10px;">Tiếp tục mua sắm</a>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</section>

@if(session('cart'))
<section id="do_action" style="margin-bottom: 40px;">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6 col-sm-offset-6">
                <div class="total_area" style="background: #F0F0E9; padding: 20px; border: 1px solid #E6E4DF;">
                    <ul>
                        <li style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px dashed #fff;">
                            Tổng tiền hàng: <span>{{ number_format($total) }} VNĐ</span>
                        </li>
                        <li style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px dashed #fff;">
                            Phí vận chuyển: <span>Miễn phí</span>
                        </li>
                        <li style="display: flex; justify-content: space-between; padding: 10px 0; font-weight: bold; font-size: 18px; color: #FE980F;">
                            Thành tiền: <span>{{ number_format($total) }} VNĐ</span>
                        </li>
                    </ul>
                    <div style="text-align: right; margin-top: 15px;">
                        <a class="btn btn-default check_out" href="{{ URL::to('/checkout') }}" style="background: #FE980F; color: #fff; padding: 10px 20px;">Thanh toán</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

@endsection