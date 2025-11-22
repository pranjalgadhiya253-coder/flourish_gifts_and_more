@extends('admin.layout.admin-master')
@section('content')
<div class="loader" id="loader">
    <img src="{{asset('images/loadergif.gif')}}" alt="Loading" class="loading-gif">
</div>
<div class="register-main">
		<div class="form">
			<div class="form-img">
				<div class="admin-profile-pic">
					<img id="selectedImage" src="https://clipart-library.com/images/ATbrxjpyc.jpg" alt="Your selected image will appear here">
				</div>
			</div>
			<div class="regis-form">
				<div class="title">
					<h2 class="admin-form-title">Registration Form</h2>
					</p>

					@if ($errors->any())
					    <div class="alert alert-danger">
					        <ul>
					            @foreach ($errors->all() as $error)
					                <li>{{ $error }}</li>
					            @endforeach
					        </ul>
					    </div>
					@endif
				</div>
				<form action="{{url('admin_register_store')}}" method="POST" enctype="multipart/form-data" class="main-admin-register-form">
					@csrf
					<input type="text" name="first_name" placeholder="First Name *" value="{{old('first_name')}}">
					<input type="text" name="last_name" placeholder="Last Name *" value="{{old('last_name')}}">
					<input type="email" name="email" placeholder="Enter Email *" value="{{old('email')}}">
					<input type="tel" name="phone" placeholder="Phone Number *" value="{{old('phone')}}">
					<input type="password" name="password" placeholder="Enter password *" >	
					<input type="file" id="imageInput" accept="image/*" onchange="displayImage()" name="image">				
					<input type="submit" class="register-button" value="REGISTER">
      
				</form>
			</div>
		</div>
	</div>
@endsection