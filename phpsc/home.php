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
    <link rel="stylesheet" href="css/slider.css" />
	   
    <title>Wi1son.com - Homepage</title>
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
      <header class="center">
	 <div id="slider">
	      <figure>
	      <img src="slides/goodbye_monopol_graffiti.jpg" alt="Goodbye Monopol">
	      <img src="slides/hamilius_graffiti.jpg" alt="Luxembourg Graffiti">
	      <img src="slides/skate_park_graffiti.jpg" alt="Luxembourg Stake Park">
	      <img src="slides/htmlcss.jpg" alt="Thanks to HTML CSS">
	      <img src="slides/goodbye_monopol_graffiti.jpg" alt="Goodbye Monopol">
	      </figure>
	</div>
      </header>
            <section class="centerHP">
        <div class="col">
	  <h3>Centre Hamilius 2013</h3>
	   <img id="inabox" src="galleries/hamilius_graffiti09.jpg" alt="Graffiti Frog" />
	      <p>Street art in the very centre of Luxembourg Ville.</p>
	       <p>A dull space under the bus terminal is brightened up by modern graffiti.</p>
	        <p>As city-dwellers pass by on their way to and from shopping and work they can check out the awesome streetart.</p>

	</div>
	
        <div class="col">
	    <h3>Hollerich Skate Park</h3>
	      <img id="inabox" src="galleries/skate_lux34.jpg" alt="Hot Graffiti Chick" />
	       <p>A treasuretrove of works depicting a decade of youth culture.</p>
		 <p>Modern graffiti rejuvinates this run down part of Hollerich.</p>
		   <p>Less inviting than some other areas of the city but a fantastic display of talent nonetheless.</p>
	</div>
	
        <div class="col">
	   <h3>Goodbye Monopol 2013</h3>
	      <img id="inabox" src="galleries/goodbye_monopol27.jpg" alt="That's me!" />
	      	<p>This exhibition of work is the <em>piece de resistance</em> of Luxembourg street art.</p>
		  <p>A chance to see world class talent in a warm and open environment.</p>
		   <p>Goodbye Monopol won't be around forever so make sure you see it before it's gone!</p>
       </div>
      </section>

    <footer>
	<p class="copyright">&copy; 2014 Matt Wilson | <a href="table.php">Manage Users</a> | <a href="http://www.wi1son.com">Dashboard</a> | <a href="credits.php">Credits</a> | <a href="logout.php">Logout</a></p>
	  </footer>
</body>
</html>

<?php } ?>

