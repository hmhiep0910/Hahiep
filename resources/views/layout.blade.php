<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Home | E-Shopper</title>
    <link href="{{asset('public/frontend/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('public/frontend/css/font-awesome.min.css')}}" rel="stylesheet">
    <link href="{{asset('public/frontend/css/prettyPhoto.css')}}" rel="stylesheet">
    <link href="{{asset('public/frontend/css/price-range.css')}}" rel="stylesheet">
    <link href="{{asset('public/frontend/css/animate.css')}}" rel="stylesheet">
	<link href="{{asset('public/frontend/css/main.css')}}" rel="stylesheet">
	<link href="{{asset('public/frontend/css/responsive.css')}}" rel="stylesheet">
    <!--[if lt IE 9]>
    <script src="js/html5shiv.js"></script>
    <script src="js/respond.min.js"></script>
    <![endif]-->       
    <link rel="shortcut icon" href="{{('public/frontend/images/ico/favicon.ico')}}">
    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="images/ico/apple-touch-icon-144-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="images/ico/apple-touch-icon-114-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="images/ico/apple-touch-icon-72-precomposed.png">
    <link rel="apple-touch-icon-precomposed" href="images/ico/apple-touch-icon-57-precomposed.png">
</head><!--/head-->

<body>
<div class="header-top" style="background: #f8f9fa; border-bottom: 1px solid #e5e5e5; padding: 6px 0; font-family: sans-serif; font-size: 13px;">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto; padding: 0 15px;">
        
        <!-- Bên phải: Menu điều hướng -->
        <ul style="display: flex; align-items: center; gap: 18px; list-style: none; margin: 0; padding: 0;">
            <li>
                <a href="#" style="color: #444; text-decoration: none; display: flex; align-items: center; gap: 5px; white-space: nowrap; transition: 0.2s;">
                    <i class="fa fa-user" style="color: #666;"></i> Tài khoản
                </a>
            </li>
            <li>
                <a href="#" style="color: #444; text-decoration: none; display: flex; align-items: center; gap: 5px; white-space: nowrap; transition: 0.2s;">
                    <i class="fa fa-heart" style="color: #666;"></i> Yêu thích
                </a>
            </li>
            <li>
                <a href="#" style="color: #444; text-decoration: none; display: flex; align-items: center; gap: 5px; white-space: nowrap; transition: 0.2s;">
                    <i class="fa fa-credit-card" style="color: #666;"></i> Thanh toán
                </a>
            </li>

            <!-- Nút Giỏ hàng mini dropdown -->
            <li class="mini-cart-wrapper" style="position: relative;">
                <a href="{{ URL::to('/gio-hang') }}" style="color: #333; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 5px; white-space: nowrap; background: #fff; border: 1px solid #e0e0e0; padding: 4px 10px; border-radius: 4px;">
                    <i class="fa fa-shopping-cart" style="color: #FE980F;"></i> Giỏ hàng
                    <span class="badge" style="background: #FE980F; color: #fff; border-radius: 10px; font-size: 11px; padding: 2px 6px;">
                        {{ session('cart') ? count(session('cart')) : 0 }}
                    </span>
                </a>

                <!-- Khối Dropdown Giỏ Hàng -->
                <div class="mini-cart-dropdown" style="display: none; position: absolute; right: 0; top: 120%; width: 300px; background: #fff; box-shadow: 0 5px 20px rgba(0,0,0,0.15); border-radius: 8px; z-index: 9999; padding: 15px; border: 1px solid #eee;">
                    <h5 style="margin-top: 0; font-weight: bold; border-bottom: 1px solid #eee; padding-bottom: 8px; color: #333; text-align: left; font-size: 14px;">
                        Sản phẩm đã thêm
                    </h5>

                    <div style="max-height: 240px; overflow-y: auto;">
                        @if(session('cart') && count(session('cart')) > 0)
                            @php $total_mini = 0; @endphp
                            @foreach(session('cart') as $id => $details)
                                @php $total_mini += $details['price'] * $details['qty']; @endphp
                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px; border-bottom: 1px dashed #f0f0f0; padding-bottom: 8px;">
                                    <img src="{{ asset('public/uploads/product/'.$details['image']) }}" alt="{{ $details['name'] }}" style="width: 42px; height: 42px; object-fit: contain; border: 1px solid #eee; border-radius: 4px; flex-shrink: 0;">
                                    <div style="flex: 1; text-align: left; overflow: hidden;">
                                        <p style="margin: 0 0 3px 0; font-size: 13px; font-weight: bold; color: #333; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $details['name'] }}</p>
                                        <div style="font-size: 12px; white-space: nowrap;">
                                            <span style="color: #FE980F; font-weight: bold;">{{ number_format($details['price']) }} VNĐ</span>
                                            <span style="color: #777;"> x {{ $details['qty'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p style="text-align: center; color: #888; padding: 15px 0; margin: 0;">Giỏ hàng đang trống!</p>
                        @endif
                    </div>

                    @if(session('cart') && count(session('cart')) > 0)
                        <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #eee;">
                            <div style="display: flex; justify-content: space-between; align-items: center; font-weight: bold; margin-bottom: 10px; color: #333; font-size: 13px;">
                                <span>Tổng tiền:</span>
                                <span style="color: #FE980F;">{{ number_format($total_mini) }} VNĐ</span>
                            </div>
                            <a href="{{ URL::to('/gio-hang') }}" class="btn btn-primary btn-block" style="background: #FE980F; border: none; font-weight: bold; text-transform: uppercase; padding: 8px 0; width: 100%; display: block; text-align: center; color: #fff; border-radius: 4px; text-decoration: none;">
                                Xem giỏ hàng
                            </a>
							<li>
                <a href="{{ URL::to('/login-checkout') }}" style="color: #444; text-decoration: none; display: flex; align-items: center; gap: 5px; white-space: nowrap; transition: 0.2s;">
                    <i class="fa fa-lock" style="color: #666;"></i> Đăng nhập
                </a>
            </li>
                        </div>
                    @endif
                </div>
            </li>

        </ul>

    </div>
</div>
    <!-- Khối Menu Thả Xuống (Dropdown Cart) -->
    <!-- Khối Menu Thả Xuống (Dropdown Cart) -->
<div class="mini-cart-dropdown" style="display: none; position: absolute; right: 0; top: 100%; width: 300px; background: #fff; box-shadow: 0 5px 20px rgba(0,0,0,0.15); border-radius: 8px; z-index: 9999; padding: 15px; border: 1px solid #eee;">
    <h5 style="margin-top: 0; font-weight: bold; border-bottom: 1px solid #eee; padding-bottom: 8px; color: #333; text-align: left; font-size: 14px;">
        Sản phẩm đã thêm
    </h5>

    <div style="max-height: 240px; overflow-y: auto;">
        @if(session('cart') && count(session('cart')) > 0)
            @php $total_mini = 0; @endphp
            @foreach(session('cart') as $id => $details)
                @php $total_mini += $details['price'] * $details['qty']; @endphp
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px; border-bottom: 1px dashed #f0f0f0; padding-bottom: 8px;">
                    <img src="{{ asset('public/uploads/product/'.$details['image']) }}" alt="{{ $details['name'] }}" style="width: 45px; height: 45px; object-fit: contain; border: 1px solid #eee; border-radius: 4px; flex-shrink: 0;">
                    <div style="flex: 1; text-align: left; overflow: hidden;">
                        <p style="margin: 0 0 3px 0; font-size: 13px; font-weight: bold; color: #333; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $details['name'] }}</p>
                        <div style="font-size: 12px; white-space: nowrap;">
                            <span style="color: #FE980F; font-weight: bold;">{{ number_format($details['price']) }} VNĐ</span>
                            <span style="color: #777;"> x {{ $details['qty'] }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <p style="text-align: center; color: #888; padding: 15px 0; margin: 0;">Giỏ hàng đang trống!</p>
        @endif
    </div>

    @if(session('cart') && count(session('cart')) > 0)
        <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #eee;">
            <div style="display: flex; justify-content: space-between; align-items: center; font-weight: bold; margin-bottom: 12px; color: #333; font-size: 13px;">
                <span style="white-space: nowrap;">Tổng tiền:</span>
                <span style="color: #FE980F; white-space: nowrap;">{{ number_format($total_mini) }} VNĐ</span>
            </div>
            <a href="{{ URL::to('/gio-hang') }}" class="btn btn-primary btn-block" style="background: #FE980F; border: none; font-weight: bold; text-transform: uppercase; padding: 8px 0; width: 100%; display: block; text-align: center; color: #fff;">
                Xem giỏ hàng
            </a>
        </div>
    @endif
</div>
            </div>
        </div>
    </div>

    <!-- CSS Cấu hình Hiệu ứng & Giao diện (Thêm đoạn style này phía trên) -->
<style>
    .header-bottom-custom {
        background-color: #333333;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    
    .nav-link-custom {
        color: #ffffff !important;
        font-weight: 500;
        font-size: 15px;
        padding: 14px 18px !important;
        display: inline-block;
        position: relative;
        text-decoration: none !important;
        transition: color 0.3s ease;
    }

    /* Hiệu ứng gạch chân chạy từ trái sang phải khi Hover */
    .nav-link-custom::after {
        content: '';
        position: absolute;
        width: 0;
        height: 3px;
        bottom: 0;
        left: 0;
        background-color: #FE980F;
        transition: width 0.3s ease-in-out;
    }

    .nav-link-custom:hover::after,
    .nav-item-custom.active .nav-link-custom::after {
        width: 100%;
    }

    .nav-link-custom:hover {
        color: #FE980F !important;
    }

    /* Đang ở trang nào thì Active nút đó */
    .nav-item-custom.active .nav-link-custom {
        color: #FE980F !important;
        font-weight: 600;
    }

    /* CSS Ô tìm kiếm */
    .search-box-custom {
        display: flex;
        align-items: center;
        background: #ffffff;
        border-radius: 20px;
        padding: 3px 5px 3px 15px;
        width: 280px;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .search-box-custom:focus-within {
        border-color: #FE980F;
        box-shadow: 0 0 8px rgba(254, 152, 15, 0.4);
        width: 320px; /* Tự động dãn rộng khi click nhập */
    }

    .search-input-custom {
        border: none;
        outline: none;
        background: transparent;
        width: 100%;
        font-size: 13px;
        color: #333;
    }

    .search-btn-custom {
        background: #FE980F;
        border: none;
        color: #fff;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.2s ease, transform 0.2s ease;
        flex-shrink: 0;
    }

    .search-btn-custom:hover {
        background: #e08307;
        transform: scale(1.05);
    }
</style>

<!-- HTML Header Bottom -->
<div class="header-bottom-custom">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            
            <!-- Menu Điều Hướng -->
            <nav style="display: flex; align-items: center;">
                <ul style="display: flex; list-style: none; margin: 0; padding: 0; align-items: center;">
                    
                    <!-- Trang chủ -->
                    <li class="nav-item-custom {{ Request::is('trang-chu') || Request::is('/') ? 'active' : '' }}">
                        <a href="{{ URL::to('/trang-chu') }}" class="nav-link-custom">Trang Chủ</a>
                    </li>

                    <!-- Menu Điện thoại -->
                    <li class="nav-item-custom" style="position: relative;">
                        <a href="#" class="nav-link-custom" style="display: flex; align-items: center; gap: 5px;">
                            Điện Thoại <i class="fa fa-angle-down" style="font-size: 12px;"></i>
                        </a>
                    </li>

                    <!-- Menu Phụ kiện -->
                    <li class="nav-item-custom" style="position: relative;">
                        <a href="#" class="nav-link-custom" style="display: flex; align-items: center; gap: 5px;">
                            Phụ Kiện <i class="fa fa-angle-down" style="font-size: 12px;"></i>
                        </a>
                    </li>

                    <!-- Tin công nghệ -->
                    <li class="nav-item-custom">
                        <a href="#" class="nav-link-custom">Tin Công Nghệ</a>
                    </li>

                    <!-- Giỏ hàng -->
                    <li class="nav-item-custom {{ Request::is('gio-hang') ? 'active' : '' }}">
                        <a href="{{ URL::to('/gio-hang') }}" class="nav-link-custom">Giỏ Hàng</a>
                    </li>

                    <!-- Liên hệ -->
                    <li class="nav-item-custom">
                        <a href="#" class="nav-link-custom">Liên Hệ</a>
                    </li>

                </ul>
            </nav>

            <!-- Ô Tìm Kiếm Tìm Kiếm Nâng Cao -->
            <form action="{{ URL::to('/tim-kiem') }}" method="POST" style="margin: 0;">
                {{ csrf_field() }}
                <div class="search-box-custom">
                    <input type="text" name="keywords_submit" class="search-input-custom" placeholder="Tìm kiếm điện thoại, phụ kiện..." required>
                    <button type="submit" class="search-btn-custom">
                        <i class="fa fa-search" style="font-size: 13px;"></i>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
	
	<section id="slider"><!--slider-->
		<div class="container">
			<div class="row">
				<div class="col-sm-12">
					<div id="slider-carousel" class="carousel slide" data-ride="carousel">
						<ol class="carousel-indicators">
							<li data-target="#slider-carousel" data-slide-to="0" class="active"></li>
							<li data-target="#slider-carousel" data-slide-to="1"></li>
							<li data-target="#slider-carousel" data-slide-to="2"></li>
						</ol>
						
						<div class="carousel-inner">
							<div class="item active">
								<div class="col-sm-6">
									<h1><span>HIỆP</span>-STORE</h1>
                                	<h2>iPhone 17 Pro Max - Titan Tự Nhiên</h2>
                                	<p>Thiết kế khung Titan siêu bền, chip A17 Pro đỉnh cao hiệu năng và hệ thống camera Zoom 5x sắc nét đẳng cấp.</p>
                               		<button type="button" class="btn btn-default get">Mua Ngay</button>
								</div>
								<div class="col-sm-6">
									<img src="{{ asset('public/frontend/images/Image1.png') }}" class="girl img-responsive" alt="" style="width: 390px; height: 356px; object-fit: contain;" />
								</div>
							</div>
							<div class="item">
								<div class="col-sm-6">
									<h1><span>HIỆP</span>-STORE</h1>
                                	<h2>Galaxy S24 Ultra - Quyền Năng AI</h2>
                                	<p>Trải nghiệm trí tuệ nhân tạo Galaxy AI đột phá, camera 200MP siêu nét cùng bút S-Pen quyền năng hỗ trợ công việc tối đa.</p>
                                	<button type="button" class="btn btn-default get">Khám Phá Ngay</button>
								</div>
								<div class="col-sm-6">
									<img src="{{ asset('public/frontend/images/ChatGPT.png') }}" class="girl img-responsive" alt="" style="width: 390px; height: 356px; object-fit: contain;" />
									
								</div>
							</div>
							
							<div class="item">
								<div class="col-sm-6">
									<h1><span>HIỆP</span>-STORE</h1>
                                	<h2>Trả Góp 0% - Thu Cũ Đổi Mới</h2>
                                	<p>Hỗ trợ trả góp 0% lãi suất, duyệt hồ sơ nhanh chóng trong 5 phút. Tặng kèm bộ sạc nhanh chính hãng và dán cường lực miễn phí.</p>
                                	<button type="button" class="btn btn-default get">Xem Ưu Đãi</button>
								</div>
								<div class="col-sm-6">
									<img src="{{ asset('public/frontend/images/ChatGPT2.png') }}" class="girl img-responsive" alt="" style="width: 390px; height: 356px; object-fit: contain;" />
									
								</div>
							</div>
							
						</div>
						
						<a href="#slider-carousel" class="left control-carousel hidden-xs" data-slide="prev">
							<i class="fa fa-angle-left"></i>
						</a>
						<a href="#slider-carousel" class="right control-carousel hidden-xs" data-slide="next">
							<i class="fa fa-angle-right"></i>
						</a>
					</div>
					
				</div>
			</div>
		</div>
	</section><!--/slider-->
	
	<section>
		<div class="container">
			<div class="row">
				<div class="col-sm-3">
					<div class="left-sidebar">
						<h2>Danh Mục</h2>
						<div class="panel-group category-products" id="accordian">
							@foreach($category as $key => $cate)
								<div class="panel panel-default">
									<div class="panel-heading">
										<h4 class="panel-title">
											<a href="{{ URL::to('/danh-muc-san-pham/' . $cate->category_id) }}">
												{{ $cate->category_name }}
											</a>
										</h4>
									</div>
								</div>
							@endforeach
						</div>
					
						<div class="brands_products"><!--brands_products-->
							<h2>Thương Hiệu</h2>
							<div class="brands-name">
								<ul class="nav nav-pills nav-stacked">
						@foreach ($brand as $key => $brand_val)
								<li>
									<a href="{{ URL::to('/thuong-hieu-san-pham/' . $brand_val->brand_id) }}">
										{{ $brand_val->brand_name }}
									</a>
								</li>
							@endforeach
								</ul>
							</div>
						</div><!--/brands_products-->
						
						{{-- <div class="price-range"><!--price-range-->
							<h2>Price Range</h2>
							<div class="well text-center">
								 <input type="text" class="span2" value="" data-slider-min="0" data-slider-max="600" data-slider-step="5" data-slider-value="[250,450]" id="sl2" ><br />
								 <b class="pull-left">$ 0</b> <b class="pull-right">$ 600</b>
							</div>
						</div><!--/price-range-->
						
						<div class="shipping text-center"><!--shipping-->
							<img src="{{('public/frontend/images/shipping.jpg')}}" alt="" />
						</div><!--/shipping-->--}}
				
					</div>
				</div>
				
				<div class="col-sm-9 padding-right">

                    @yield('content')
					
				
					
				</div>
			</div>
		</div>
	</section>
	
<footer id="footer"><!--Footer-->
    <!-- Top Footer: Đăng ký nhận tin & Giới thiệu ngắn -->
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col-sm-4">
                    <div class="companyinfo">
                        <h2><span>PHONE</span>-STORE</h2>
                        <p>Hệ thống bán lẻ điện thoại, máy tính bảng, phụ kiện chính hãng giá tốt nhất. Cam kết bảo hành uy tín, giao hàng toàn quốc.</p>
                    </div>
                </div>
                <div class="col-sm-8">
                    <div class="col-sm-3">
                        <div class="video-gallery text-center">
                            <a href="#">
                                <div class="iframe-img">
                                    <img src="{{ asset('public/frontend/images/baohanh.jpg') }}" alt="Bảo hành 12 tháng" />
                                </div>
                                <div class="overlay-icon">
                                    <i class="fa fa-shield"></i>
                                </div>
                            </a>
                            <p>Bảo hành 1 đổi 1</p>
                            <h2>12 Tháng</h2>
                        </div>
                    </div>
                    
                    <div class="col-sm-3">
                        <div class="video-gallery text-center">
                            <a href="#">
                                <div class="iframe-img">
                                    <img src="{{ asset('public/frontend/images/giao.jpg') }}" alt="Giao hàng siêu tốc" />
                                </div>
                                <div class="overlay-icon">
                                    <i class="fa fa-truck"></i>
                                </div>
                            </a>
                            <p>Giao hàng tận nơi</p>
                            <h2>Toàn quốc</h2>
                        </div>
                    </div>
                    
                    <div class="col-sm-3">
                        <div class="video-gallery text-center">
                            <a href="#">
                                <div class="iframe-img">
                                    <img src="{{ asset('public/frontend/images/tra.jpg') }}" alt="Trả góp 0%" />
                                </div>
                                <div class="overlay-icon">
                                    <i class="fa fa-credit-card"></i>
                                </div>
                            </a>
                            <p>Hỗ trợ trả góp</p>
                            <h2>Lãi suất 0%</h2>
                        </div>
                    </div>
                    
                    <div class="col-sm-3">
                        <div class="video-gallery text-center">
                            <a href="#">
                                <div class="iframe-img">
                                    <img src="{{ asset('public/frontend/images/doi.jpg') }}" alt="Đổi trả nhanh chóng" />
                                </div>
                                <div class="overlay-icon">
                                    <i class="fa fa-refresh"></i>
                                </div>
                            </a>
                            <p>Đổi trả dễ dàng</p>
                            <h2>Trong 30 ngày</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Widget Footer: Cột danh mục, chính sách, hỗ trợ -->
    <div class="footer-widget">
        <div class="container">
            <div class="row">
                <div class="col-sm-2">
                    <div class="single-widget">
                        <h2>HỖ TRỢ KHÁCH HÀNG</h2>
                        <ul class="nav nav-pills nav-stacked">
                            <li><a href="#">Hướng dẫn mua hàng</a></li>
                            <li><a href="#">Hướng dẫn thanh toán</a></li>
                            <li><a href="#">Tra cứu đơn hàng</a></li>
                            <li><a href="#">Chính sách giao hàng</a></li>
                            <li><a href="#">Câu hỏi thường gặp</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="single-widget">
                        <h2>DANH MỤC HOT</h2>
                        <ul class="nav nav-pills nav-stacked">
                            <li><a href="#">iPhone Chính Hãng</a></li>
                            <li><a href="#">Samsung Galaxy</a></li>
                            <li><a href="#">Xiaomi Giá Rẻ</a></li>
                            <li><a href="#">Sạc, Cáp, Tai Nghe</a></li>
                            <li><a href="#">Ốp Lưng - Kính Cường Lực</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="single-widget">
                        <h2>CHÍNH SÁCH</h2>
                        <ul class="nav nav-pills nav-stacked">
                            <li><a href="#">Chính sách bảo hành</a></li>
                            <li><a href="#">Chính sách đổi trả</a></li>
                            <li><a href="#">Chính sách bảo mật</a></li>
                            <li><a href="#">Điều khoản dịch vụ</a></li>
                            <li><a href="#">Trả góp qua thẻ tín dụng</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="single-widget">
                        <h2>VỀ CHÚNG TÔI</h2>
                        <ul class="nav nav-pills nav-stacked">
                            <li><a href="#">Giới thiệu cửa hàng</a></li>
                            <li><a href="#">Hệ thống chi nhánh</a></li>
                            <li><a href="#">Tuyển dụng mới nhất</a></li>
                            <li><a href="#">Liên hệ hợp tác</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-3 col-sm-offset-1">
                    <div class="single-widget">
                        <h2>ĐĂNG KÝ NHẬN ƯU ĐÃI</h2>
                        <form action="#" class="searchform">
                            <input type="text" placeholder="Nhập địa chỉ email của bạn..." />
                            <button type="submit" class="btn btn-default"><i class="fa fa-arrow-circle-o-right"></i></button>
                            <p style="margin-top: 10px;">Nhận ngay các thông tin khuyến mãi hot nhất và mã giảm giá mua điện thoại mỗi tuần.</p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bottom Footer: Bản quyền -->
    <div class="footer-bottom">
        <div class="container">
            <div class="row">
                <p class="pull-left">Copyright © {{ date('Y') }} Cửa Hàng Điện Thoại Chính Hãng. All rights reserved.</p>
                <p class="pull-right">Hệ thống Website bán hàng Laravel</p>
            </div>
        </div>
    </div>
</footer><!--/Footer-->
	

  
    <script src="{{asset('public/frontend/js/jquery.js')}}"></script>
	<script src="{{asset('public/frontend/js/bootstrap.min.js')}}"></script>
	<script src="{{asset('public/frontend/js/jquery.scrollUp.min.js')}}"></script>
	<script src="{{asset('js/price-range.js')}}"></script>
    <script src="{{asset('public/frontend/js/jquery.prettyPhoto.js')}}"></script>
    <script src="{{asset('public/frontend/js/main.js')}}"></script>
</body>
</html>