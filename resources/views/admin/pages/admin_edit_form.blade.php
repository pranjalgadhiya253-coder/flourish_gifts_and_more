@extends('admin.layout.admin-master')
@section('content')
<div class="loader" id="loader">
    <img src="{{asset('images/loadergif.gif')}}" alt="Loading" class="loading-gif">
</div>
<div class="register-main">
		<div class="form">
			<div class="form-img">
				<div class="admin-profile-pic">
					<img id="selectedImage" src="{{asset('images/admins/'.$data->image)}}" alt="Your selected image will appear here">
				</div>
			</div>
			<div class="regis-form">
				<div class="title">
					<h2 class="admin-form-title">Update Admin Profile</h2>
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
				<form action="{{url('admin_update')}}" method="POST" enctype="multipart/form-data" class="main-admin-register-form">
					@csrf
					<input type="hidden" name="id" value="{{$data->id}}">
					<input type="text" name="first_name" placeholder="First Name *" value="{{old('first_name',$data->first_name)}}">
					<input type="text" name="last_name" placeholder="Last Name *" value="{{old('last_name',$data->last_name)}}" style="width:40%">
					<input type="email" name="email" placeholder="Enter Email *" value="{{old('email',$data->email)}}">
					<input type="tel" name="phone" placeholder="Phone Number *" value="{{old('phone',$data->phone)}}">	
					<input type="text" name="password" placeholder="password *" value="{{old('password',$data->password)}}">	
					<input type="file" id="imageInput" accept="image/*" onchange="displayImage()" name="image">	
					<input type="hidden" name="current_image" value="{{$data->image}}">	
					<input type="submit" class="register-button" value="UPDATE">
				</form>
			</div>
		</div>
	</div>
@endsection