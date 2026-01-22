<?php

	session_start();
	
	if(!isset($_SESSION['logged'])){
		// if no session then display error and redirect to login
		echo '<p><b style="color:red">Secure Area</b><br />Login to view this page.</p>';
		header( "refresh:5;url=login.php" );
		exit();
	} else{
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <link rel='shortcut icon' href='favicon.ico' type='image/x-icon' />
    <link href="//netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/fonts.css" />
	
	  <title>Wi1son.com - Goodbye Monopol Gallery</title>
	  <meta name="description" content="Matt Wilson's PHP Experiment" />

<!-- JQuery -->
<script type="text/javascript" src="http://code.jquery.com/jquery-latest.min.js"></script>

<!-- Add fancyBox -->
<link rel="stylesheet" href="js/fancybox/source/jquery.fancybox.css?v=2.1.5" type="text/css" media="screen" />
<script type="text/javascript" src="js/fancybox/source/jquery.fancybox.pack.js?v=2.1.5"></script>

<!-- Me - show images on load & fancybox call -->
<script type="text/javascript" src="js/mattjs.js"></script>

<!-- Goog-->
<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-46939605-1', 'wi1son.com');
  ga('send', 'pageview');

</script>
</head>
  <body>
      <div class="social">
	 <a style="color: #6eb7e4" href="https://twitter.com/mattwi1son" target="_blank"><i alt="Twitter" class="fa fa-twitter-square fa-2x"></i></a>
	  <a style="color: #3b5998" href="https://www.facebook.com/matthewwi1son" target="_blank"><i alt="Facebook" class="fa fa-facebook-square fa-2x"></i></a>
	    <a style="color: #0077b5" href="http://lu.linkedin.com/in/matthewwi1son" target="_blank"><i alt="LinkedIn" class="fa fa-linkedin-square fa-2x"></i></a>
	      <a style="color: #ecf0f1" href="mailto:m@spamprivacy.com?Subject=Wi1son.com%20Email" target="_top"><i alt="Contact" class="fa fa-envelope fa-2x"></i></a>
    </div>
      
	    <h1 class="logo">Luxembourg StreetArt</h1>

<nav>
        <ul class="navmain">
	  <li><a href="home.php" target="_self"><i class="fa fa-home fa-3x"></i></a></li>
	    <li><a href="gallery.php" target="_self"><i class="fa fa-camera-retro fa-3x"></i></a></li>
	      <li><a href="about.php" target="_self"><i class="fa fa-quote-left fa-3x"></i></a></li>
		<li><a href="contact.php" target="_self"><i class="fa fa-envelope-o fa-3x"></i></a></li>
</ul>
</nav>
	      <br>
		<h2>Goodbye Monopol Exhibition 2013</h2>
	      
	    
<!-- Polaroid gallery -->
<div class="row">
	<div class="large-12 columns" style="overflow: visible">
		<ul class="polaroids large-block-grid-4 small-block-grid-2">
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol00.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol00.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol01.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol01.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol02.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol02.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol03.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol03.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol04.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol04.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol05.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol05.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol06.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol06.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol07.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol07.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol08.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol08.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol09.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol09.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol10.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol10.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol11.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol11.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol12.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol12.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol13.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol13.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol14.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol14.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol15.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol15.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol16.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol16.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol17.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol17.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol18.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol18.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol19.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol19.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol20.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol20.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol21.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol21.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol22.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol22.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol23.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol23.jpg" />
				</a>
			</li>
			<li>
				<a href="galleries/goodbye_monopol24.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol24.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol25.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol25.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol26.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol26.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol27.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol27.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol28.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol28.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol29.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol29.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol30.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol30.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol31.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol31.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol32.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol32.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol33.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol33.jpg" />
				</a>
			</li>
			<li>
				<a rel="gallery" class="fancybox" href="galleries/goodbye_monopol34.jpg" title=" ">
					<img alt="Goodbye Monopol Luxembourg Graffiti" src="galleries/goodbye_monopol34.jpg" />
				</a>
			</li>		
		</ul>
	</div>
</div>
<br>
  <br>
<!-- /Polaroid gallery -->
    <footer>
	<p class="copyright">&copy; 2014 Matt Wilson | <a href="table.php">Manage Users</a> | <a href="http://www.wi1son.com">Dashboard</a> | <a href="credits.php">Credits</a> | <a href="logout.php">Logout</a></p>
	  </footer>
</body>
</html>

<?php } ?>

