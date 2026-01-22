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
	
    <title>Wi1son.com - Credits & References</title>
	<meta name="description" content="Matt Wilson's PHP Experiment" />
	
	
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
  
  <h2>Credits</h2><br>

    <div class="creds">
      

   
   <ul>
       			<li>
				<a href="http://zurb.com/playground/css3-polaroids" title="CSS Polaroids | zurb.com">
					<img alt="CSS Polaroids | zurb.com" src="images/polaroid_credit.png" height="200px" />
				</a>
			</li>
			<li>
				<a href="http://www.123rf.com/photo_14048233_background-of-red-brick-wall-pattern-texture-great-for-graffiti-inscriptions.html"> 
				      <img alt="Brick Pattern" src="images/bg_brick.jpg" height="200px">
				</a>
			</li>
			<li>
				<a href="http://demosthenes.info/blog/627/Make-A-Responsive-CSS3-Image-Slider"> 
				      <img alt="CSS Slider" src="images/css_slider_credit.png" height="200px">
				</a>
			</li>
				<li>
				<a href="http://commons.wikimedia.org/wiki/File:Soderledskyrkan_brick_wall.jpg"> 
				      <img alt="Brick Background" src="slides/htmlcss.jpg" height="200px">
				</a>
			</li>
    
    
    
   </ul>
    </div>
    
            <h2>All images are copyright of the respective artists or owners</h2>
    
    <footer>
	<p class="copyright">&copy; 2014 Matt Wilson | <a href="table.php">Manage Users</a> | <a href="http://www.wi1son.com">Dashboard</a> | <a href="credits.php">Credits</a> | <a href="logout.php">Logout</a></p>
	  </footer>
</body>
</html>

<?php } ?>

