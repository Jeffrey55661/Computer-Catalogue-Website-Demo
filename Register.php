<?php include "src/Class_User.php"?>
<?php include "includes/Bootstrap.php" ?>

<head>
    <nav class="navbar navbar-expand-lg bg-body-tertiary" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand text-decoration-underline">Jeffrey Chiang</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav">

                    <li class="nav-item">
                        <a class="nav-link" href="Home.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="Search.php">Browse/Search</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Authentication
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="Login.php">Login</a></li>
                            <li><a class="dropdown-item" href="Register.php">Register</a></li>
                        </ul>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
</head>

<br>

<body style="background-color: #3d3d3d;">
    <div align="center">
        <div style="width:800px">

        <?php
					
		    if(isset($_POST['submit']))
			{
				$username = $_POST['username'];
				$password = $_POST['password'];
				$email = $_POST['email'];

				if(User::Contains('Username', $username)) 
				{
					echo "<font color=#CC0000> Error: This username already exists! </font></br>";
				}
				if(User::Contains('Email', $email)) 
				{
					echo "<font color=#CC0000> Error: This email already exists! </font></br>";
				}
				if(!User::Contains('Username', $username) &&
				   !User::Contains('Email', $email)) 
				{
					$user = new User($email, $username, $password);
					$user->Save(); //not static
					echo "<font color=#ffffff> Your account is successfully created!";
				}				
			}
					
		?>

        <form action = '#' method = 'post'>
			<div class="form-group">
			    <label for = 'username' style= 'float:left; color: white; text-decoration: underline;'>Username</label>
			    <input type = 'text' name='username' class = 'form-control' required>
                <br>
						
			    <label for = 'password' style= 'float:left; color: white; text-decoration: underline;'>Password</label>
			    <input type = 'password' name='password' class = 'form-control' required>
                <br>
						
			    <label for = 'email' style= 'float:left; color: white; text-decoration: underline;'>Email</label>
			    <input type = 'email' name='email' class = 'form-control' required>
			    <br>
						
                <input type = 'submit'  name = 'submit' value = 'Register' class="btn btn-outline-light">
                <br>
                <br>

                <a href="Login.php" style= 'color: white;'>Already have an account? Login here!</a>
			</div>
		</form>

        </div>
    </div>
</body>