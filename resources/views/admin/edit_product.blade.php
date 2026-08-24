@extends('admin_layout')
@section('admin_content')
  <div class="row">
            <div class="col-lg-12">
                    <section class="panel">
                        <header class="panel-heading">
                            Cập Nhật Sản Phẩm
                        </header>
                        	<?php

use Illuminate\Support\Facades\Session;

	$message = Session::get('message');
	if($message){
		echo '<span class="text-alert">'.$message.'</span>';
		Session::put('message', null);
	}
	?>
                        <div class="panel-body">
                            <div class="position-center">
                                @foreach($edit_product as $key => $pro_val)
    <form role="form" action="{{ URL::to('/update-product/' . $pro_val->product_id) }}" method="post" enctype="multipart/form-data">
        {{ csrf_field() }}

        <div class="form-group">
            <label>Tên sản phẩm</label>
            <input type="text" name="product_name" class="form-control" value="{{ $pro_val->product_name }}">
        </div>

        <div class="form-group">
            <label>Giá sản phẩm</label>
            <input type="text" name="product_price" class="form-control" value="{{ $pro_val->product_price }}">
        </div>

        <div class="form-group">
            <label>Hình ảnh sản phẩm</label>
            <input type="file" name="product_image" class="form-control">
            @if($pro_val->product_image)
                <img src="{{ URL::to('public/uploads/product/' . $pro_val->product_image) }}" height="100" width="100" style="margin-top: 10px; object-fit: cover;">
            @endif
        </div>

        <div class="form-group">
            <label>Mô tả sản phẩm</label>
            <textarea style="resize: none" rows="5" class="form-control" name="product_desc">{{ $pro_val->product_desc }}</textarea>
        </div>

        <div class="form-group">
            <label>Nội dung sản phẩm</label>
            <textarea style="resize: none" rows="5" class="form-control" name="product_content">{{ $pro_val->product_content }}</textarea>
        </div>

        <div class="form-group">
            <label>Danh Mục Sản Phẩm</label>
            <select name="product_cate" class="form-control input-sm m-bot15">
                @foreach($cate_product as $key => $cate)
                    @if($cate->category_id == $pro_val->category_id)
                        <option selected value="{{ $cate->category_id }}">{{ $cate->category_name }}</option>
                    @else
                        <option value="{{ $cate->category_id }}">{{ $cate->category_name }}</option>
                    @endif
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Thương Hiệu</label>
            <select name="product_brand" class="form-control input-sm m-bot15">
                @foreach($brand_product as $key => $brand)
                    @if($brand->brand_id == $pro_val->brand_id)
                        <option selected value="{{ $brand->brand_id }}">{{ $brand->brand_name }}</option>
                    @else
                        <option value="{{ $brand->brand_id }}">{{ $brand->brand_name }}</option>
                    @endif
                @endforeach
            </select>
        </div>

                                <button type="submit" name="update_product" class="btn btn-info" style="margin-top: 15px;">Cập Nhật Sản Phẩm</button>
    </form>
@endforeach
                                </div>
                            
                                </div>
                                
                            </form>
                            </div>

                        </div>
                    </section>

            </div>
 @endsection
