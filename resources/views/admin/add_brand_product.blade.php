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
                                <!-- Đường dẫn gửi form -->
                                <form role="form" action="{{ URL::to('/save-brand-product') }}" method="post">
                                    {{ csrf_field() }}
                                    <div class="form-group">
                                        <label>Tên Thương Hiệu</label>
                                        <input type="text" name="brand_product_name" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Mô Tả Thương Hiệu</label>
                                        <textarea class="form-control" name="brand_product_desc" required></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label>Hiển Thị</label>
                                        <select name="brand_product_status" class="form-control input-sm m-bot15">
                                            <option value="0">Ẩn</option>
                                            <option value="1">Hiển thị</option>
                                        </select>
                                    </div>
                                    <button type="submit" name="add_brand_product" class="btn btn-info">Thêm Thương Hiệu</button>
                                </form>
                            </div>

                        </div>
                    </section>

            </div>
 @endsection
