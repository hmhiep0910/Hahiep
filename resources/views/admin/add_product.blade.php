@extends('admin_layout')
@section('admin_content')
  <div class="row">
            <div class="col-lg-12">
                    <section class="panel">
                        <header class="panel-heading">
                            Thêm Danh Mục Sản Phẩm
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
                                <form role="form" action="{{URL::to('/save-product')}}" method="post" enctype="multipart/form-data">
                                    {{ csrf_field() }}
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Tên Sản Phẩm</label>
                                    <input type="text" name="product_name" class="form-control" id="exampleInputEmail1" placeholder="Tên Danh Mục">
                                </div>
                                 <div class="form-group">
                                    <label for="exampleInputEmail1">Gía Sản Phẩm</label>
                                    <input type="text" name="product_price" class="form-control" id="exampleInputEmail1" placeholder="Tên Danh Mục">
                                </div>
                                 <div class="form-group">
                                    <label for="exampleInputPassword1">Hình ảnh Sản Phẩm</label>
                                    <input type="file" name="product_image" class="form-control" id="exampleInputEmail1" >
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputPassword1">Mô Tả Sản Phẩm</label>
                                    <textarea class="form-control" name="product_desc" id="exampleInputPassword1" placeholder="Mô Tả Sản Phẩm">
                                    </textarea>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputPassword1">Nội Dung Sản Phẩm</label>
                                    <textarea class="form-control" name="product_content" id="exampleInputPassword1" placeholder="Mô Tả Nội Dung Sản Phẩm">
                                    </textarea>
                                </div>
                                 <div class="form-group">
                                    <label for="exampleInputPassword1">Danh Mục Sản Phẩm</label>
                                          <select name="product_cate" class="form-control input-sm m-bot15">
                                            @foreach ($cate_product as $key => $cate )
                                            <option value="{{ $cate->category_id }}">{{ $cate->category_name }}</option>
                                            @endforeach
                                            
                                            
                                            
                                </select>
                                </div>
                                 <div class="form-group">
                                    <label for="exampleInputPassword1">Thương Hiệu</label>
                                          <select name="product_brand" class="form-control input-sm m-bot15">
                                            @foreach ($brand_product as $key => $brand )
                                            <option value="{{ $brand->brand_id }}">{{ $brand->brand_name }}</option>
                                            @endforeach
                                            
                                </select>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputPassword1">Hiển thị</label>
                                          <select name="product_status" class="form-control input-sm m-bot15">
                                            <option value="0">ẩn</option>
                                            <option value="1">Hiển thị</option>
                                            
                                </select>
                                </div>
                            
                                </div>
                                <button type="submit" name="add_product" class="btn btn-info">Thêm Sản Phẩm</button>
                            </form>
                            </div>

                        </div>
                    </section>

            </div>
 @endsection
