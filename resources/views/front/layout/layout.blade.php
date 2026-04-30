<!-- /*
* Bootstrap 5
* Template Name: Furni
* Template Author: Untree.co
* Template URI: https://untree.co/
* License: https://creativecommons.org/licenses/by/3.0/
*/ -->
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="author" content="Untree.co">
  <link rel="shortcut icon" href="favicon.png">

  <meta name="description" content="" />
  <meta name="keywords" content="bootstrap, bootstrap4" />

		<!-- Bootstrap CSS -->
		<link href="{{ asset('front/furni-1.0.0/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
<link href="{{ asset('front/furni-1.0.0/css/tiny-slider.css') }}" rel="stylesheet">
<link href="{{ asset('front/furni-1.0.0/css/style.css') }}" rel="stylesheet">
		<title>Furni Free Bootstrap 5 Template for Furniture and Interior Design Websites by Untree.co </title>
	</head>

	<body>

		
	  @include('front.layout.header')

        @yield('front_content')

        @include('front.layout.footer')

	

		

		

		

		
		

		


		<script src="{{ asset('front/furni-1.0.0/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('front/furni-1.0.0/js/tiny-slider.js') }}"></script>
<script src="{{ asset('front/furni-1.0.0/js/custom.js') }}"></script>
	</body>

</html>
