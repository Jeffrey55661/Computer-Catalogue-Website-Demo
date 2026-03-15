<?php ob_start(); //Turn ON Output buffering ?>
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

            $saved_username = "";
            $saved_password = "";

            if (isset($_COOKIE["Remember_Username"]) AND 
                isset($_COOKIE["Remember_Password"]))
            {
                $saved_username = $_COOKIE["Remember_Username"];
                $saved_password = $_COOKIE["Remember_Password"];
            }

			if(isset($_GET['Timeout']))
            {
				echo "<font color=#CC0000>Session expired due to inactivity.";
				echo "<br>Please log in again!</font>";
			}

            if(isset($_GET['Logout']))
            {
				echo "<font color=#0dff00>Succesfully logged out!";
			}

			if(!isset($_SESSION))
            {
				session_start();
			}

            if(isset($_POST['submit']))
		    {
				$username = $_POST['username'];
				$password = $_POST['password'];

                if(User::Login($username, $password))
                {
                    if(isset($_POST['submit']))
                    {
                        $username = $_POST['username'];
				        $password = $_POST['password'];
                        $checkbox = $_POST['Remember_Me'];

                        if(isset($checkbox))
				        {
					        $expiration = time() + (60*60*24*365); //1 year
					        setcookie("Remember_Username", $username, $expiration);
					        setcookie("Remember_Password", $password, $expiration);
				        }
                        else
                        {
                            setcookie("Remember_Username", "");
                            setcookie("Remember_Password", "");
                        }
                    }

					$_SESSION['USERNAME'] = $username;
					$_SESSION['USER_ID'] = User::Get_VALUE("User_ID", $username);
					$_SESSION['Role_ID'] = User::Get_VALUE("Role_ID", $username);

                    header('Location: Member/Home.php');
                }
                else 
                {
                    echo "<font color=#CC0000> Error: Invalid Username or Password! </font></br>";
                }
			}
					
		?>

        <form action = '#' method = 'post'>
			<div class="form-group">
			    <label for = 'username' style= 'float:left; color: white; text-decoration: underline;'>Username</label>
				<input type = 'text' name='username' <?php echo "value='".$saved_username."'"; ?> class = 'form-control' required>
                <br>
						
				<label for = 'password' style= 'float:left; color: white; text-decoration: underline;'>Password</label>
				<input type = 'password' name='password' <?php echo "value='".$saved_password."'"; ?> class = 'form-control' required>
				<br>

                <input type = "checkbox" name = "Remember_Me" <?php echo (!empty($saved_username))? "checked":""; ?>><font color=#ffffff> Remember Me</font>
				<br>
				<br>
						
                <input type = 'submit'  name = 'submit' value = 'Login' class="btn btn-outline-light">
                <br>
                <br>

                <a href="Register.php" style= 'color: white;'>Don't have an account? Register here!</a>
			</div>
		</form>

        </div>
    </div>
</body>