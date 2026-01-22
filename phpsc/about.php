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

    <title>Wi1son.com - About StreetArt</title>
	<meta name="description" content="Matt Wilson's PHP Experiment" />
	
<!-- MyJS -->
	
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
  	    <h2>StreetArt History</h2>
    <div>
        <div class="story">
	  <h3>Tell me about StreetArt...</h3>
	 <p><strong>Street art</strong> is an umbrella term defining forms of visual art created in public locations, usually unsanctioned artwork executed outside of the context of traditional art venues. The term gained popularity during the graffiti art boom of the early 1980s and continues to be applied to subsequent incarnations. <strong>Stencil graffiti, wheatpasted poster art or sticker art, and street installation or sculpture</strong> are common forms of <strong>modern street art</strong>. <strong>Video projection, yarn bombing and Lock On sculpture</strong> became popularized at the turn of the 21st century.</p>

<p>The terms <strong>"urban art", "guerrilla art", "post-graffiti" and "neo-graffiti"</strong> are also sometimes used when referring to artwork created in these contexts. Traditional spray-painted graffiti artwork itself is often included in this category, excluding
<strong>territorial graffiti</strong> or pure <strong>vandalism.</strong></p>

<p>Artists who choose the streets as their gallery are often doing so from a preference to communicate directly with the public at large, free from perceived confines of the formal art world. Street artists sometimes present socially relevant
content infused with esthetic value, to attract attention to a cause or as a form of <em>"art provocation".</em></p>

<p>Street artists often travel between countries to spread their designs. Some artists have gained cult-followings, media and art world attention, and have gone on to work commercially in the styles which made their work known on the streets.</p><br>
<a href="http://en.wikipedia.org/wiki/Street_art">Source: Wikipedia</a>
	</div>
    </div>
    <footer>
	<p class="copyright">&copy; 2014 Matt Wilson | <a href="table.php">Manage Users</a> | <a href="http://www.wi1son.com">Dashboard</a> | <a href="credits.php">Credits</a> | <a href="logout.php">Logout</a></p>
	  </footer>
</body>
</html>



<?php } ?>