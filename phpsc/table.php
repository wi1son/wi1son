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
		   
    <title>Wi1son.com - Table</title>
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
<br>     
		<h2 style="padding-top:70px; text-align:center">Account Management for <?php echo ($_SESSION['logged']) ?></h2>
<div class="center">
<fieldset>
   <h2 style="text-align:center">Registered User Information</h2>
        <table border ="1", class="center";>
            <tr><th>Date</th><th>Name</th><th>Password</th><th>Email</th></tr>
        <?php
			$users = array();
			
			$file = fopen("accounts.txt","r");

			while(!feof($file))
			{
				$line_of_text = fgets($file);
				$line = explode("|",$line_of_text);
				array_push($users,$line);
				echo "<tr><td>".$line[0]."</td><td>".$line[1]."</td><td>".$line[2]."</td><td>".$line[3]."</td></tr>";
			}

			fclose($file);
			

        ?>
        </table>
			<h3>Edit and mange users</h3>
		<form action="save.php" method="post">
            <p>Username:</p> <input type="text" name="name"><br>
            <p>Password:</p> <input type="text" name="password"><br>
            <p>Email:</p> <input type="text" name="email"><br>
            <input type="submit" value ="Update">
        </form>
		
		<br>
		<br>     
        <h3>Other useful pages</h3>
			<ul class="center">
			<li><a href="table.php" alt="View and Edit User Details" target="_self"><i class="fa fa-list fa-2x"></i></a></li>
            <li><a href="logout.php" alt="Logout" target="_self"><i class="fa fa-unlock-alt fa-2x"></i></a></li>
			</ul>
		</fieldset>
		</div>
        <br>
    <footer>
	<p class="copyright">&copy; 2014 Matt Wilson | <a href="table.php">Manage Users</a> | <a href="http://www.wi1son.com">Dashboard</a> | <a href="credits.php">Credits</a> | <a href="logout.php">Logout</a></p>
	  </footer>
</body>
</html>

<?php } ?>
  