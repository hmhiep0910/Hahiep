@extends('layout')
@section('content')

@foreach($product_details as $key => $value)
<!-- 1. PHẦN CHI TIẾT SẢN PHẨM -->
<div class="product-details" style="margin-bottom: 40px;"><!--product-details-->
    
    <!-- Cột trái: Hình ảnh sản phẩm chính và ảnh nhỏ -->
    <div class="col-sm-5">
        <div class="view-product" style="text-align: center; border: 1px solid #eee; padding: 15px; border-radius: 8px;">
            <img src="{{ URL::to('public/uploads/product/' . $value->product_image) }}" alt="{{ $value->product_name }}" style="max-height: 320px; width: auto; object-fit: contain;" />
        </div>
        
        <div id="similar-product" class="carousel slide text-center" data-ride="carousel" style="margin-top: 15px;">
            <div class="carousel-inner">
                <div class="item active">
                    <img src="{{ URL::to('public/uploads/product/' . $value->product_image) }}" width="60" style="border: 2px solid #007bff; border-radius: 4px; padding: 2px; margin: 0 2px;">
                    <img src="{{ URL::to('public/uploads/product/' . $value->product_image) }}" width="60" style="border: 1px solid #ddd; border-radius: 4px; padding: 2px; margin: 0 2px;">
                    <img src="{{ URL::to('public/uploads/product/' . $value->product_image) }}" width="60" style="border: 1px solid #ddd; border-radius: 4px; padding: 2px; margin: 0 2px;">
                </div>
            </div>
        </div>
    </div>

    <!-- Cột phải: Thông tin sản phẩm từ SQL & Form Thêm giỏ hàng -->
    <div class="col-sm-7">
        <div class="product-information" style="padding-left: 10px;">
            <h2 style="font-size: 22px; font-weight: bold; color: #111; margin-top: 0;">{{ $value->product_name }}</h2>
            
            <p style="color: #666; margin-bottom: 12px; font-size: 13px;">
                Mã SP: <b style="color: #333;">{{ $value->product_id }}</b> | 
                Thương hiệu: <b style="color: #0066cc;">{{ $value->brand_name }}</b> |
                Danh mục: <b style="color: #0066cc;">{{ $value->category_name }}</b>
            </p>

            <div style="margin-bottom: 15px;">
                <span style="font-size: 26px; font-weight: bold; color: #0066cc;">{{ number_format((float)$value->product_price) }} VNĐ</span>
            </div>

            <!-- Cấu hình lựa chọn mẫu -->
            <div style="margin-bottom: 10px; font-size: 13px;">
                <span style="display: inline-block; width: 90px; color: #444;">Dung Lượng:</span>
                <button type="button" class="btn btn-default btn-xs" style="border-color: #007bff; color: #007bff; font-weight: bold; padding: 3px 10px;">128G</button>
                <button type="button" class="btn btn-default btn-xs" style="padding: 3px 10px;">256G</button>
                <button type="button" class="btn btn-default btn-xs" style="padding: 3px 10px;">512G</button>
            </div>

            <div style="margin-bottom: 10px; font-size: 13px;">
                <span style="display: inline-block; width: 90px; color: #444;">Màu sắc:</span>
                <button type="button" class="btn btn-default btn-xs" style="padding: 3px 10px;">Titan Đen</button>
                <button type="button" class="btn btn-default btn-xs" style="border-color: #007bff; color: #007bff; font-weight: bold; padding: 3px 10px;">Titan Xanh</button>
                <button type="button" class="btn btn-default btn-xs" style="padding: 3px 10px;">Titan Trắng</button>
            </div>

            <!-- Form xử lý thêm vào giỏ hàng -->
            <form action="{{ URL::to('/save-cart') }}" method="POST" style="margin-top: 15px;">
                {{ csrf_field() }}
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                    <label style="font-weight: normal; margin: 0; font-size: 13px;">Số lượng:</label>
                    <input name="qty" type="number" min="1" value="1" style="width: 60px; text-align: center; height: 34px; border: 1px solid #ccc; border-radius: 4px;" />
                    <input name="productid_hidden" type="hidden" value="{{ $value->product_id }}" />
                    
                    <button type="submit" class="btn btn-favourite cart" style="background: #0066cc; color: #fff; border: none; padding: 8px 18px; border-radius: 4px; font-weight: bold;">
                        <i class="fa fa-shopping-cart"></i> Thêm giỏ hàng
                    </button>
                </div>
            </form>

            <p style="font-size: 13px; margin-bottom: 15px;">
                <b>Tình trạng:</b> <span class="label label-success">Còn hàng</span>
            </p>

            <!-- Khung ưu đãi -->
            <div style="border: 1px dashed #28a745; background: #f8fff9; border-radius: 8px; padding: 12px;">
                <h4 style="font-size: 13px; font-weight: bold; color: #28a745; margin-top: 0; margin-bottom: 8px;">KHUYẾN MÃI / ƯU ĐÃI</h4>
                <ul style="list-style: none; padding-left: 0; margin-bottom: 0; line-height: 1.8; font-size: 13px; color: #333;">
                    <li><i class="fa fa-check-circle" style="color: #28a745; margin-right: 6px;"></i> Tặng bộ sạc Type C to C chính hãng</li>
                    <li><i class="fa fa-check-circle" style="color: #28a745; margin-right: 6px;"></i> Dán cường lực miễn phí</li>
                    <li><i class="fa fa-check-circle" style="color: #28a745; margin-right: 6px;"></i> Máy cũ đổi mới trợ giá cao</li>
                    <li><i class="fa fa-check-circle" style="color: #28a745; margin-right: 6px;"></i> Giao hàng COD toàn quốc</li>
                </ul>
            </div>
        </div>
    </div>
</div><!--/product-details-->

<!-- 2. PHẦN MÔ TẢ & CHI TIẾT SẢN PHẨM (TABS) -->
<div class="category-tab shop-details-tab"><!--category-tab-->
    <div class="col-sm-12">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#details" data-toggle="tab">Mô tả sản phẩm</a></li>
            <li><a href="#companyprofile" data-toggle="tab">Chi tiết sản phẩm</a></li>
            <li><a href="#reviews" data-toggle="tab">Đánh giá</a></li>
        </ul>
    </div>
    <div class="tab-content" style="padding: 15px;">
        <div class="tab-pane fade active in" id="details">
            <p>{!! $value->product_desc !!}</p>
        </div>
        
        <div class="tab-pane fade" id="companyprofile">
            <p>{!! $value->product_content !!}</p>
        </div>
        
        <div class="tab-pane fade" id="reviews">
            <div class="col-sm-12">
                <p><b>Viết đánh giá của bạn</b></p>
                <form action="#">
                    <span>
                        <input type="text" placeholder="Họ tên"/>
                        <input type="email" placeholder="Địa chỉ email"/>
                    </span>
                    <textarea name=""></textarea>
                    <button type="button" class="btn btn-default pull-right" style="background: #FE980F; color: #fff;">Gửi đánh giá</button>
                </form>
            </div>
        </div>
    </div>
</div><!--/category-tab-->
@endforeach

<!-- 3. PHẦN SẢN PHẨM GỢI Ý (CAROUSEL) -->
<div class="recommended_items"><!--recommended_items-->
    <h2 class="title text-center">SẢN PHẨM GỢI Ý</h2>
    
    <div id="recommended-item-carousel" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
            @foreach($relate->chunk(3) as $index => $chunk)
                <div class="item {{ $index == 0 ? 'active' : '' }}">
                    @foreach($chunk as $product)
                        <div class="col-sm-4">
                            <div class="product-image-wrapper">
                                <div class="single-products">
                                    <div class="productinfo text-center">
                                        <a href="{{ URL::to('/chi-tiet-san-pham/' . $product->product_id) }}">
                                            <img src="{{ URL::to('public/uploads/product/' . $product->product_image) }}" alt=""/>
                                            <h2>{{ number_format((float)$product->product_price) }} VNĐ</h2>
                                            <p>{{ $product->product_name }}</p>
                                        </a>
                                        <button type="button" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Thêm giỏ hàng</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
        
        <a class="left recommended-item-control" href="#recommended-item-carousel" data-slide="prev">
            <i class="fa fa-angle-left"></i>
        </a>
        <a class="right recommended-item-control" href="#recommended-item-carousel" data-slide="next">
            <i class="fa fa-angle-right"></i>
        </a>
    </div>
</div><!--/recommended_items-->
<form action="{{ URL::to('/save-cart') }}" method="POST">
    {{ csrf_field() }}
    <span>
        <label>Số lượng:</label>
        <input name="qty" type="number" value="1" min="1" style="width: 60px; text-align: center; height: 38px; display: inline-block;" />
        <input name="productid_hidden" type="hidden" value="{{ $value->product_id }}" />
        
        <button type="submit" class="btn btn-fwd btn-primary" style="margin-left: 10px;">
            <i class="fa fa-shopping-cart"></i> Thêm giỏ hàng
        </button>
    </span>
</form>

@endsection