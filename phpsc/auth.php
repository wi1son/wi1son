<?php 
session_start();

            $name = $_POST['name'];
            $password = $_POST['password'];
			$login_status = false;

?>
   
<!DOCTYPE html>
<html lang="en">
    <head> 
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <link rel='shortcut icon' href='favicon.ico' type='image/x-icon' />
    <link href="//netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/fonts.css" />

    <title>Wi1son.com - Authoristing...</title>
	<meta name="description" content="Matt Wilson's PHP Experiment" />
	
<!-- MyJS -->
    <script src="//code.jquery.com/jquery-2.1.1.min.js"></script>
	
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
   <body>
    <div class="center">
    <fieldset>
        <h2>Login</h2>
        <?php
			if(isset($_POST["submit"])){
			
				$file = fopen("accounts.txt","r");
				
				while(! feof($file))
				{
					  $line_of_text = fgets($file);
					  
					  $line = explode("|",$line_of_text);
					  
					  if( $line[1] == $name && $line[2] == $password){
						$login_status = true;
						break;
					  }
				}

				fclose($file);
				
				
				if($login_status == true){
					$_SESSION["logged"] = $name;
					// LOG ACCESS ONLY FOR INFO
					$F = fopen('login.log','a');
					$today = date("F j, Y, g:i a");
					fwrite($F, $today." | ".$_POST['name']."\r\n");
					fclose($F);
					?>
			<fieldset>
			<h3 style="center">Login Successful</h3>		

			</fieldset>
			         <script type="text/javascript">
                              $(document).ready(function() {
                                window.setTimeout(function(){
                                window.location.href = "table.php";
                            }, 2000);
                            });
                    </script>
			
					<?php
				
				}else{
					?>
			<div>	
			<fieldset>
			<p>Password Incorrect - Please try again.</p>
			<form action="auth.php" method="POST">
             Your name: <input type="text" name="name"><br>
             Your password: <input type="password" name="password"><br>
									<input type="submit" value="Login" name="submit">
            </form>
			</fieldset>
			</div>
	
					<?php
				}
				
			
			}
			
		?>

    </body>
    <footer>
	<p class="copyright">&copy; 2014 Matt Wilson | <a href="table.php">Manage Users</a> | <a href="http://www.wi1son.com">Dashboard</a> | <a href="credits.php">Credits</a> | <a href="logout.php">Logout</a></p>
	  </footer>
</body>
</html>



