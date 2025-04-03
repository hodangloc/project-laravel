@extends('frontend.layouts.app')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
        <h4><i class="icon fa fa-check">Thông báo!</i></h4>
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
        <h4><i class="icon fa fa-check">Thông báo!</i></h4>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
	<section id="cart_items">
		<div class="container">
			<div class="breadcrumbs">
				<ol class="breadcrumb">
				  <li><a href="#">Home</a></li>
				  <li class="active">Check out</li>
				</ol>
			</div><!--/breadcrums-->

			<div class="review-payment">
				<h2>Review & Payment</h2>
			</div>

			<div class="table-responsive cart_info">
				<table class="table table-condensed">
					<thead>
						<tr class="cart_menu">
							<td class="image">Item</td>
							<td class="description">Name</td>
							<td class="price">Price</td>
							<td class="quantity">Quantity</td>
							<td class="total">Total</td>
							<td></td>
						</tr>
					</thead>
					<tbody>
						@php
							$tong = 0;
						@endphp
						@foreach ($product as $key => $value)
							@php
								$getImage = json_decode($value['image'], true);
								$image = $getImage[0];
								$qty = $value['qty'];
								$price = explode("$", $value['price']);
								$price = $price[0];
							
								$total = $qty * $price;
								$tong = $tong + $total;
							@endphp
							<tr>
								<td class="cart_product">
									<a href=""><img src="{{ asset('uploads/product/'. $image) }}" width="150px" alt=""></a>
								</td>
								<td class="cart_description">
									<h4><a href="">{{ $value['name'] }}</a></h4>
									<p>{{ $value['id'] }}</p>
								</td>
								<td class="cart_price">
									<p>{{ $value['price'] }}</p>
								</td>
								<td class="cart_quantity">
									<div class="cart_quantity_button">
										<a class="cart_quantity_up" data-id="{{ $value['id'] }}" href=""> + </a>
										<input class="cart_quantity_input" type="text" name="quantity" value="{{ $qty }}" autocomplete="off" size="2">
										<a class="cart_quantity_down" data-id="{{ $value['id'] }}" href=""> - </a>
									</div>
								</td>
								<td class="cart_total">
									<p class="cart_total_price">{{ $total }}$</p>
								</td>
								<td class="cart_delete">
									<a class="cart_quantity_delete" data-id="{{ $value['id'] }}" href=""><i class="fa fa-times"></i></a>
								</td>
							</tr>
						@endforeach
					</tbody>
				</table>
			</div>
		</div>
	</section> <!--/#cart_items-->

	<section id="do_action">
		<form action="" method="POST">
			@csrf
			<div class="container">
				<div class="col-sm-6">
					<div class="total_area">
						<ul>
							<li>Cart Sub Total <span>${{ $tong }}</span></li>
							<li>Shipping Cost <span>Free</span></li>
							<li>Total <span>${{ $tong }}</span></li>
						</ul>
							<a class="btn btn-default update" href="">Update</a>
							<button class="btn btn-default check_out">Order</button>
					</div>
				</div>
			</div>
		</form>
	</section><!--/#do_action-->
@endsection