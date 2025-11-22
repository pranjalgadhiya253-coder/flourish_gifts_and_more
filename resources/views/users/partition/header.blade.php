<header class="header">
	<div class="top_panel">
		<div class="top_panel_part1">
			<i class="fa-solid fa-phone"></i>
			<p>+111-222-333</p>
			<i class="fa-solid fa-envelope"></i>
			<p>abc@gmail.com</p>
		</div>
		<div class="top_panel_part1">
			<i class="fa-brands fa-twitter"></i>
			<i class="fa-brands fa-facebook-f"></i>
			<i class="fa-brands fa-instagram"></i>
			<i class="fa-brands fa-linkedin"></i>
		</div>		
	</div>
	<nav class="navigation">
		<div class="logo">
			<a href="{{route('home')}}"><img clss="main_logo" src="{{asset('images/logo.png')}}" alt="logo"></a>
		</div>
		<div class="listing">
			<ul class="points">
				<li><a href="{{route('home')}}">Home</a></li>	
				<li><a href="{{route('about_us')}}">About Us</a></li>	
				<li><a href="{{route('collections')}}">Collections</a></li>
				<li><a href="{{route('blogs')}}">Blog</a></li>
				<li><a href="{{route('contact_us')}}">Contact Us</a></li>
			</ul>
		</div>
		<div class="profile-cart">
			<a href="{{route('userprofile')}}"><i class="fa-solid fa-user"></i></a>
			<a href="{{ route('cart') }}" class="header-cart-count">
    		<i class="fa-solid fa-cart-shopping"></i>
			    <span class="cart-count">
			        {{ session('cartCount_' . session('user'), 0) > 0 ? session('cartCount_' . session('user'), 0) : '' }}
			    </span>
			</a>
			<a href="{{ route('orders') }}"><i class="fa-solid fa-box-open"></i><span class="header-orders" onclick="redirectToOrders(false)">Orders</span></a>
		</div>
	</nav>
</header>