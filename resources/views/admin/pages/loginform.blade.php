@extends('admin.layout.admin-master')
@section('content')
<div class="register-main">
		<div class="form">
			<div class="form-img">
				<img class="bg" src="{{asset('images/company_poster.png')}}">
			</div>
			<div class="regis-form">
				<div class="title" id="login-title">
					<h2>Admin Login</h2>
				</div>
				<form action="{{url('admin_login_show')}}" method="POST" class="admin-register-form">
					@csrf
					<input type="email" name="email" placeholder="Enter Email ID" id="admin-input">
					@error('email')
				    <div class="alert alert-danger">*{{ $message }}</div>
					@enderror
					<input type="password" name="password" placeholder="Enter Password" id="admin-input">
					@error('password')
				    <div class="alert alert-danger">*{{ $message }}</div>
					@enderror
					<input type="submit" class="register-button" value="LOGIN">
				</form>
			</div>
		</div>
	</div>
@endsection