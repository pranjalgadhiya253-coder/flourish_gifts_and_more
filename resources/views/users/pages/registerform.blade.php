@extends('users.layout.master')
@section('content')
<div class="loader" id="loader">
    <img src="{{asset('images/loadergif.gif')}}" alt="Loading" class="loading-gif">
</div>
<div class="register-main">
		<div class="form">
			<div class="form-img">
				<img class="bg" src="{{asset('images/company_poster.png')}}">
			</div>
			<div class="regis-form">
				<div class="title">
					<h2>Registration Form</h2>
					<p>Already have an account?<a class="login-link" href="{{route('login_form')}}"> Login</a>
					</p>
				</div>
				<form action="{{url('users_register_store')}}" method="POST" enctype="multipart/form-data">
					@csrf
					<input type="text" name="first_name" placeholder="First Name *" value="{{old('first_name')}}">
					@error('first_name')
				    <div class="alert alert-danger">*{{ $message }}</div>
					@enderror
					<input type="text" name="last_name" placeholder="Last Name *" value="{{old('last_name')}}">
					@error('last_name')
				    <div class="alert alert-danger">*{{ $message }}</div>
					@enderror
					<input type="email" name="email" placeholder="Enter Email *" value="{{old('email')}}">
					@error('email')
				    <div class="alert alert-danger">*{{ $message }}</div>
					@enderror
					<input type="tel" name="phone" placeholder="Phone Number *" value="{{old('phone')}}">
					@error('phone')
				    <div class="alert alert-danger">*{{ $message }}</div>
					@enderror
					<input type="password" name="password" placeholder="Enter password *" >
					@error('password')
				    <div class="alert alert-danger">*{{ $message }}</div>
					@enderror
					<input type="re-password" name="confirm_password" placeholder="Enter confirm password *" >
					@error('confirm_password')
				    <div class="alert alert-danger">*{{ $message }}</div>
					@enderror
					<input type="text" name="address" placeholder="Enter Your Address" >	
					@error('address')
				    <div class="alert alert-danger">*{{ $message }}</div>
					@enderror				
					<input type="submit" class="register-button" value="REGISTER">
				</form>
			</div>
		</div>
	</div>
@endsection