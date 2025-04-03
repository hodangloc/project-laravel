@extends('frontend.layouts.app')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
        <h4><i class="icon fa fa-check">Thông báo!</i></h4>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
        <h4><i class="icon fa fa-check">Thông báo!</i></h4>
        {{ session('error') }}
    </div>
@endif
<section>
	<div class="container">
		<div class="col-sm-9">
			<div class="table-responsive cart_info">
				<table class="table table-condensed">
					<thead>
						<tr class="cart_menu">
							<td class="id">Id</td>
							<td class="image">Image</td>
							<td class="description">Name</td>
							<td class="price">Price</td>	
							<td class="total">Action</td>
							
						</tr>
					</thead>
					<tbody>
						@if ($products->count() == 0)
                            <tr>
                                <td colspan="5" class="text-center">Không có sản phẩm nào</td>
                            </tr>
                        @else
                            @foreach ($products as $value)
                                @php
                                    $getImage = json_decode($value['image'], true);
                                    $image = $getImage[0];
                                @endphp
                                <tr>
                                    <td class="cart_price">
                                        <p>{{ $value['id'] }}</p>
                                    </td>
                                    <td class="cart_product">
                                        <a href=""><img src="{{ asset('uploads/product/'. $image) }}" alt="" width="100px"></a>
                                    </td>
                                    <td class="cart_description">
                                        <h4><a href="">{{ $value['name'] }}</a></h4>
                                    </td>
                                    <td class="cart_price">
                                        <p>{{ $value['price'] }}</p>
                                    </td>
                                    <td class="cart_total">
                                        <a href="{{ route('account.edit-product', ['id' => $value->id]) }}" class="btn btn-success">Edit</a>
                                        <form action="{{ route('product.destroy', ['id' => $value->id]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
					</tbody>
				</table>
			</div>
		</div>
	</div>
</section>
@endsection