@extends('users.layout.master')
@section('content')
<div class="register-main">
		<div class="form">
			<div class="form-img">
				<img class="bg" src="{{asset('images/company_poster.png')}}">
			</div>
			<div class="regis-form">
				<div class="title">
					<h2>Login Form</h2>
					<p>Create new account?<a class="login-link" href="{{route('registration_form')}}"> Registration</a></p>
				</div>
				<form action="{{route('user_login_show')}}" method="post" enctype="multipart/form-data">
					@csrf
					<input type="email" name="email" placeholder="Enter Email ID">
					@error('email')
				    <div class="alert alert-danger">*{{ $message }}</div>
					@enderror
					<input type="password" name="password" placeholder="Enter Password">
					@error('password')
				    <div class="alert alert-danger">*{{ $message }}</div>
					@enderror
					<input type="submit" class="register-button" value="LOGIN">
				</form>
			</div>
		</div>
	</div>
@endsection