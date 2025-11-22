<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="{{asset('css/backend.css')}}">
	<script type="text/javascript" src="{{asset('js/admin.js')}}" defer></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/  fontawesome.min.js" integrity="sha512-C8qHv0HOaf4yoA7ISuuCTrsPX8qjolYTZyoF  RKNA9dFKnxgzIHnYT  OJhXQIt6zwpIFzCrRzUBuVgtC4e5K1nhA==" crossorigin="anonymous" referrerpolicy="no-referrer">  </script>
    <!-- bootstrap -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
	<title></title>
	@if(Request::is('dashboard'))
	<style type="text/css">
		.sidenav ul li:nth-of-type(1) {
		    display: flex;
		    width: 100%;
		    margin-bottom: 6%;
		    height: 50px;
		    padding-left: 11%;
		    background: rgba(255, 255, 255, 0.08);
    		border-left: 4px solid white;
		}
	</style>
	@endif
	@if(Request::is('macrameproducts_crud'))
	<style type="text/css">
		.collections-categories div:nth-of-type(1){
		    background: rgba(255, 255, 255, 0.08);
		    border-left: 4px solid white;
		}
	</style>
	@endif
	@if(Request::is('plants_crud'))
	<style type="text/css">
		.collections-categories div:nth-of-type(2){
		    background: rgba(255, 255, 255, 0.08);
		    border-left: 4px solid white;
		}
	</style>
	@endif
	@if(Request::is('customizedproducts_crud'))
	<style type="text/css">
		.collections-categories div:nth-of-type(3){
		    background: rgba(255, 255, 255, 0.08);
		    border-left: 4px solid white;
		}
	</style>
	@endif
	@if(Request::is('giftboxhampers_crud'))
	<style type="text/css">
		.collections-categories div:nth-of-type(4){
		    background: rgba(255, 255, 255, 0.08);
		    border-left: 4px solid white;
		}
	</style>
	@endif
	@if(Request::is('beautyandgrooming_crud'))
	<style type="text/css">
		.collections-categories div:nth-of-type(5){
		    background: rgba(255, 255, 255, 0.08);
		    border-left: 4px solid white;
		}
	</style>
	@endif
	@if(Request::is('macrameproducts_addnew_form') || Route::is('macrame.edit'))
	<style type="text/css">
		.collections-categories div:nth-of-type(1){
		    background: rgba(255, 255, 255, 0.08);
		    border-left: 4px solid white;
		}
	</style>
	@endif
	@if(Request::is('plants_addnew_form')) || Route::is('plants.edit'))
	<style type="text/css">
		.collections-categories div:nth-of-type(2){
		    background: rgba(255, 255, 255, 0.08);
		    border-left: 4px solid white;
		}
	</style>
	@endif
	@if(Request::is('customizedproducts_addnew_form') || Route::is('customizedproducts.edit'))
	<style type="text/css">
		.collections-categories div:nth-of-type(3){
		    background: rgba(255, 255, 255, 0.08);
		    border-left: 4px solid white;
		}
	</style>
	@endif
	@if(Request::is('giftboxhampers_addnew_form') || Route::is('giftboxhampers.edit'))
	<style type="text/css">
		.collections-categories div:nth-of-type(4){
		    background: rgba(255, 255, 255, 0.08);
		    border-left: 4px solid white;
		}
	</style>
	@endif
	@if(Request::is('beautyandgrooming_addnew_form') || Route::is('beautyandgrooming.edit'))
	<style type="text/css">
		.collections-categories div:nth-of-type(5){
		    background: rgba(255, 255, 255, 0.08);
		    border-left: 4px solid white;
		}
	</style>
	@endif
	@if(Request::is('admin_registration') || Request::is('admin_login') || Route::is('admin.edit') || Route::is('adminprofile'))
	<style type="text/css">
		header{
			display: none;
		}
		.loader{
			display: none;
		}
	</style>
	@endif
	@if(Request::is('popularproduct_crud'))
	<style type="text/css">
		.sidenav ul li:nth-of-type(2){
		    background: rgba(255, 255, 255, 0.08);
		    border-left: 4px solid white;
		}
	</style>
	@endif
	@if(Request::is('blog_crud'))
	<style type="text/css">
		.sidenav ul li:nth-of-type(3){
		    background: rgba(255, 255, 255, 0.08);
		    border-left: 4px solid white;
		}
	</style>
	@endif
	@if(Request::is('orders_crud'))
	<style type="text/css">
		.sidenav ul li:nth-of-type(4){
		    background: rgba(255, 255, 255, 0.08);
		    border-left: 4px solid white;
		}
	</style>
	@endif
	@if(Request::is('blog_addnew_form') || Route::is('blog.edit'))
	<style type="text/css">
		#imageContainer {
		    width: 32%;
		    height: fit-content;
		    border: 1px solid lightgrey;
		    position: absolute;
		    top: 17%;
		    right: 7%;
		}
		.sidenav ul li:nth-of-type(3){
		    background: rgba(255, 255, 255, 0.08);
		    border-left: 4px solid white;
		}
	</style>
	@endif
	@if(Route::is('assign.courier.form'))
	<style type="text/css">
		.welcome-admin {
		    font-size: 30px;
		    text-transform: uppercase;
		    font-weight: 700;
		    text-align: center;
		    padding-top: 12px;
		    color: #666666;
		    margin-left: 1%;
		}
	</style>
	@endif
	@if(Route::is('courier.form'))
	<style type="text/css">
		.welcome-admin {
		    font-size: 30px;
		    text-transform: uppercase;
		    font-weight: 700;
		    text-align: center;
		    padding-top: 12px;
		    color: #666666;
		    margin-left: 1%;
		}
	</style>
	@endif
</head>