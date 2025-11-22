<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="{{asset('css/frontend.css')}}">
	<script type="text/javascript" src="{{asset('js/users.js')}}" defer></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/  fontawesome.min.js" integrity="sha512-C8qHv0HOaf4yoA7ISuuCTrsPX8qjolYTZyoF  RKNA9dFKnxgzIHnYT  OJhXQIt6zwpIFzCrRzUBuVgtC4e5K1nhA==" crossorigin="anonymous" referrerpolicy="no-referrer">  </script>
	<title>FLOURISH GIFTS AND MORE</title>
	@if(Request::is('registration_form'))
	<style type="text/css">
		header{
			display: none;
		}
		footer{
			display: none;
		}
		.register-main form {
		    border: 1px solid transparent;
		    height: auto;
		    padding-left: 14px;
		    margin-top: 30px;
		    width: 85%;
		}
	</style>
	@endif
	@if(Request::is('login_form'))
	<style type="text/css">
		header{
			display: none;
		}
		footer{
			display: none;
		}
		.register-main input:nth-of-type(2){
		    width: 83.2%;
		}
		.register-main input:nth-of-type(3){
		    width: 83.2%;
		}
		.register-main h2 {
		    color: #233255;
		    font-size: 29px;
		    margin-bottom: 0px;
		    margin-top: 20%;
		}
	</style>
	@endif
	@if(Request::is('userprofile_edit'))
	<style type="text/css">
		header{
			display: none;
		}
		footer{
			display: none;
		}
		
	</style>
	@endif
	@if(Request::is('cart'))
	<style type="text/css">
		header{
			display: none;
		}
		footer{
			display: none;
		}
	</style>
	@endif
	@if(Route::is('comments.show'))
	<style type="text/css">
		header {
			display: none;
		}
		footer {
			display: none;
		}
	</style>
	@endif
	@if(Request::is('generate-qrcode'))
	<style type="text/css">
		header{
			display: none;
		}
		footer{
			display: none;
		}
	</style>
	@endif
</head>