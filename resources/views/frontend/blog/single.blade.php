@extends('frontend.layouts.app')

@section('content')

<section>
	<div class="container">
		<div class="row">
			<div class="col-sm-3">
				<div class="left-sidebar">
					<h2>Category</h2>
					<div class="panel-group category-products" id="accordian"><!--category-productsr-->
						<div class="panel panel-default">
							<div class="panel-heading">
								<h4 class="panel-title">
									<a data-toggle="collapse" data-parent="#accordian" href="#sportswear">
										<span class="badge pull-right"><i class="fa fa-plus"></i></span>
										Sportswear
									</a>
								</h4>
							</div>
							<div id="sportswear" class="panel-collapse collapse">
								<div class="panel-body">
									<ul>
										<li><a href="">Nike </a></li>
										<li><a href="">Under Armour </a></li>
										<li><a href="">Adidas </a></li>
										<li><a href="">Puma</a></li>
										<li><a href="">ASICS </a></li>
									</ul>
								</div>
							</div>
						</div>
						<div class="panel panel-default">
							<div class="panel-heading">
								<h4 class="panel-title">
									<a data-toggle="collapse" data-parent="#accordian" href="#mens">
										<span class="badge pull-right"><i class="fa fa-plus"></i></span>
										Mens
									</a>
								</h4>
							</div>
							<div id="mens" class="panel-collapse collapse">
								<div class="panel-body">
									<ul>
										<li><a href="">Fendi</a></li>
										<li><a href="">Guess</a></li>
										<li><a href="">Valentino</a></li>
										<li><a href="">Dior</a></li>
										<li><a href="">Versace</a></li>
										<li><a href="">Armani</a></li>
										<li><a href="">Prada</a></li>
										<li><a href="">Dolce and Gabbana</a></li>
										<li><a href="">Chanel</a></li>
										<li><a href="">Gucci</a></li>
									</ul>
								</div>
							</div>
						</div>
						
						<div class="panel panel-default">
							<div class="panel-heading">
								<h4 class="panel-title">
									<a data-toggle="collapse" data-parent="#accordian" href="#womens">
										<span class="badge pull-right"><i class="fa fa-plus"></i></span>
										Womens
									</a>
								</h4>
							</div>
							<div id="womens" class="panel-collapse collapse">
								<div class="panel-body">
									<ul>
										<li><a href="">Fendi</a></li>
										<li><a href="">Guess</a></li>
										<li><a href="">Valentino</a></li>
										<li><a href="">Dior</a></li>
										<li><a href="">Versace</a></li>
									</ul>
								</div>
							</div>
						</div>
						<div class="panel panel-default">
							<div class="panel-heading">
								<h4 class="panel-title"><a href="#">Kids</a></h4>
							</div>
						</div>
						<div class="panel panel-default">
							<div class="panel-heading">
								<h4 class="panel-title"><a href="#">Fashion</a></h4>
							</div>
						</div>
						<div class="panel panel-default">
							<div class="panel-heading">
								<h4 class="panel-title"><a href="#">Households</a></h4>
							</div>
						</div>
						<div class="panel panel-default">
							<div class="panel-heading">
								<h4 class="panel-title"><a href="#">Interiors</a></h4>
							</div>
						</div>
						<div class="panel panel-default">
							<div class="panel-heading">
								<h4 class="panel-title"><a href="#">Clothing</a></h4>
							</div>
						</div>
						<div class="panel panel-default">
							<div class="panel-heading">
								<h4 class="panel-title"><a href="#">Bags</a></h4>
							</div>
						</div>
						<div class="panel panel-default">
							<div class="panel-heading">
								<h4 class="panel-title"><a href="#">Shoes</a></h4>
							</div>
						</div>
					</div><!--/category-products-->
				
					<div class="brands_products"><!--brands_products-->
						<h2>Brands</h2>
						<div class="brands-name">
							<ul class="nav nav-pills nav-stacked">
								<li><a href=""> <span class="pull-right">(50)</span>Acne</a></li>
								<li><a href=""> <span class="pull-right">(56)</span>Grüne Erde</a></li>
								<li><a href=""> <span class="pull-right">(27)</span>Albiro</a></li>
								<li><a href=""> <span class="pull-right">(32)</span>Ronhill</a></li>
								<li><a href=""> <span class="pull-right">(5)</span>Oddmolly</a></li>
								<li><a href=""> <span class="pull-right">(9)</span>Boudestijn</a></li>
								<li><a href=""> <span class="pull-right">(4)</span>Rösch creative culture</a></li>
							</ul>
						</div>
					</div><!--/brands_products-->
					
					<div class="price-range"><!--price-range-->
						<h2>Price Range</h2>
						<div class="well">
							 <input type="text" class="span2" value="" data-slider-min="0" data-slider-max="600" data-slider-step="5" data-slider-value="[250,450]" id="sl2" ><br />
							 <b>$ 0</b> <b class="pull-right">$ 600</b>
						</div>
					</div><!--/price-range-->
					
					<div class="shipping text-center"><!--shipping-->
						<img src="{{ asset('frontend/images/home/shipping.jpg') }}" alt="" />
					</div><!--/shipping-->
				</div>
			</div>
			<div class="col-sm-9">
				<div class="blog-post-area">
					<h2 class="title text-center">Latest From our Blog</h2>
					
					<div class="single-blog-post">
						<h3>{{ $getBlog['title'] }}</h3>
						<div class="post-meta">
							<ul>
								<li><i class="fa fa-user"></i> Mac Doe</li>
								<li><i class="fa fa-clock-o"></i> 1:33 pm</li>
								<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
							</ul>
						</div>
						<a href="">
							<img src="{{ asset('/uploads/blog/'. $getBlog['image']) }}" alt="">
						</a>
						<p>{!! $getBlog['content'] !!}</p> 

						<div class="pager-area">
							<ul class="pager pull-right">	 
								@if ($pre) 
									<li><a href="{{ route('blog.single', $pre) }}">Pre</a></li>
								@endif
								
								@if ($next) 	
									<li><a href="{{ route('blog.single', $next)}} ">Next</a></li>
								@endif
							</ul>
						</div>
					</div>
				</div><!--/blog-post-area-->

				<div class="rating-area">
					<ul class="ratings">
						<li class="rate-this">Rate this item:</li>
							<div class="rate">
				                <div class="vote">		
				                    <div class="star_1 ratings_stars"><input value="1" type="hidden"></div>
				                    <div class="star_2 ratings_stars"><input value="2" type="hidden"></div>
				                    <div class="star_3 ratings_stars"><input value="3" type="hidden"></div>
				                    <div class="star_4 ratings_stars"><input value="4" type="hidden"></div>
				                    <div class="star_5 ratings_stars"><input value="5" type="hidden"></div>
				                    <span class="rate-np">{{ $num }}</span>
			                	</div> 
			            	</div>
					</ul>
					<ul class="tag">
						<li>TAG:</li>
						<li><a class="color" href="">Pink <span>/</span></a></li>
						<li><a class="color" href="">T-Shirt <span>/</span></a></li>
						<li><a class="color" href="">Girls</a></li>
					</ul>
				</div><!--/rating-area-->

				<div class="socials-share">
					<a href=""><img src="{{ asset('frontend/images/blog/socials.png')}}" alt=""></a>
				</div><!--/socials-share-->
				<div class="response-area">
					<h2>RESPONSES</h2>
					<ul class="media-list">  
						@foreach ($getCmt as $value) 	
							@if($value['level'] == 0)
							<li class="media" >
								<a class="pull-left" href="">
									<img class="media-object" src="{{ asset('/uploads/avatar/member/'. $value['avatar_user']) }}" width="150px" alt="">
								</a>
								<div class="media-body">
									<ul class="sinlge-post-meta">
										<li><i class="fa fa-user"></i>{{ $value['name_user'] }}</li>
										<li><i class="fa fa-clock-o"></i> 1:33 pm</li>
										<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
									</ul>
									<p>{{ $value['cmt'] }}</p>
									<a class="btn btn-primary reply" id="{{ $value['id'] }}"><i class="fa fa-reply"></i>Reply</a>
									<br>
									<br>
									<div>
										<form method="POST" action="" style="display:none;" class="form-reply" id="formReply">	
										@csrf				
											<div class="blank-arrow">
												<label>Reply comment</label>
											</div>
											<span></span>
											<input type="hidden" name="id_blog" value="{{ $getBlog['id'] }}">
											<input type="hidden" name="level" value="" class="idCmt">
											<textarea name="repComment" class="repComment" rows="2"></textarea>
											<p class="err2"></p>
											<button type="submit" class="btn btn-primary">Post Reply comment</button> 	
										</form>
									</div>
								</div>
							</li>	
							@foreach ($getCmt as $value2) 
								@if($value2['level'] == $value['id'])
									<li class="media second-media">
										<a class="pull-left" href="#">
											<img class="media-object" src="{{ asset('/uploads/avatar/member/'. $value2['avatar_user']) }}" width="150px" alt="">
										</a>
										<div class="media-body">
											<ul class="sinlge-post-meta">
												<li><i class="fa fa-user"></i><?php echo $value2['name_user']; ?></li>
												<li><i class="fa fa-clock-o"></i> 1:33 pm</li>
												<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
											</ul>
											<p><?php echo $value2['cmt']; ?></p>	
										</div>
									</li>
								@endif
							@endforeach
						@endif
					@endforeach
					</ul>							
				</div><!--/Response-area-->
				<div class="replay-box">
					<div class="row">
						<form method="POST" action="{{ route('blog.comment') }}" class="form-cmt">
							@csrf
							<div class="col-sm-12">
								<h2>Leave a replay</h2>
								<div class="text-area">
									<div class="blank-arrow">
										<label>Your Name</label>
									</div>
									<span></span>
									<input type="hidden" name="id_blog" value="{{ $getBlog['id'] }}">
									<input type="hidden" name="level" value="0" class="idCmt">
									<textarea name="comment" class="comment" rows="11"></textarea>
									<p class="err"></p>
									<button type="submit" class="btn btn-primary">Post comment</button> 
								</div>
							</div>
						</form>
					</div>
				</div><!--/Repaly Box-->
			</div>	
		</div>
	</div>
</section>

@endsection

@section('js')

<script>  	
	$(document).ready(function() {
		$.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
		//vote
		$('.ratings_stars').hover(
            function() {
                $(this).prevAll().andSelf().addClass('ratings_hover');
            },
            function() {
                $(this).prevAll().andSelf().removeClass('ratings_hover');
            }
        );
		$('.ratings_stars').click(function(){
			var checkLogin = "{{ Auth::check() }}";

			if (checkLogin) {
				var rate =  $(this).find('input').val();
		        alert(rate);

				if ($(this).hasClass('ratings_over')) {
					$('ratings_stars').removeClass('ratings_over');
					$(this).prevAll().andSelf().addClass('ratings_over');
				} else {
					$(this).prevAll().andSelf().addClass('ratings_over');
				}
				$.ajax ({
					type: "POST",
					url: '{{ route("blog.rate") }}',
					data: {
						rate: rate,
						id_blog: "{{ $getBlog['id'] }}",
						id_user: "{{ Auth::id() }}"
					},
					success:function(data) {
						console(data);
					}
				});
			} else {
				alert("Vui lòng đăng nhập");
			}
		});
		
		$('.form-cmt').submit(function(event) {
			event.preventDefault();
        	var checkLogin = "{{ Auth::check() }}";
			var getCmt = $("textarea.comment").val();

        	if (!checkLogin) {
				alert("Vui lòng đăng nhập");
				return false;
			}

			if (getCmt == "") {
				$("p.err").text("Vui lòng nhập bình luận");
				return false;
			}else{
				$("p.err").text("");
			}
			
			$.ajax({
				type: "POST",
				url: "{{ route('blog.comment') }}",
				data: {
					comment: getCmt,
					id_blog: "{{ $getBlog['id'] }}",
				},
				success:function(data){
					console.log(data);
					$("textarea.comment").val("");
				},
				error:function(xhr) {
					console.log(xhr);
					alert("Có lỗi xảy ra, vui lòng thử lại.");
				}
			});
        });

		$(".reply").click(function() {
			$(".form-reply").hide();
			var getId = $(this).attr("id");
			// alert(getId);
			$(".idCmt").val(getId);
			$(".form-reply").show();
		});

		$(".form-reply").submit(function(event) {
			event.preventDefault();
			var checkLogin = "{{ Auth::check() }}";
			var repCmt = $(this).find("textarea.repComment").val();

			if (!checkLogin) {
				alert("Vui lòng đăng nhập");
				return false;
			}
		
			if (repCmt == "") {
				$("p.err2").text("Vui lòng nhập bình luận");
				return false;
			}else {
				$("p.err2").text("");
			}
			$.ajax ({
				type: "POST",
				url: "{{ route('blog.repComment') }}",
				data: {
					_token: "{{ csrf_token() }}",
					repComment: repCmt,
					id_blog: "{{ $getBlog['id'] }}",
					level: $(".idCmt").val()
				},
				success:function(data) {
					console.log(data);
					$("textarea.repComment").val("");
				},
				error:function(xhr) {
					console.log(xhr);
					alert("Có lỗi xảy ra, vui lòng thử lại.");
				}
			})
		})
	});
</script>
@endsection