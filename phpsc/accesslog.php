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

    <title>Wi1son.com - Access Log</title>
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
  	    <h2>Access History</h2>
                     <div class="center">
                        <fieldset>
                        <pre>
                            <?php
				foreach (glob("login.log") as $filename) { 
				$str = file_get_contents($filename);
				echo preg_replace('!\r?\n!', '<br>', $str);
                            }
                            ?>	
                        </pre>
                        <br><br>
                        <h2 style="text-align: center";>Other useful pages</h2>
            <ul class="center">
            <li><a href="user.php" alt="User Details" target="_self"><i class="fa fa-users fa-2x"></i></a></li>
            <li><a href="accesslog.php" alt="Access Log" target="_self"><i class="fa fa-unlock-alt fa-2x"></i></a></li>
            <li><a href="home.php" alt="Homepage" target="_self"><i class="fa fa-home fa-2x"></i></a></li>
            </ul>
                        </fieldset>
                 </div>
    <footer>
	<p class="copyright">&copy; 2014 Matt Wilson | <a href="credits.php">Credits</a> | <a href="http://www.wi1son.com">Dashboard</a>| <a href="logout.php">Logout</a></p>
	  </footer>
</body>
</html>



<?php } ?>