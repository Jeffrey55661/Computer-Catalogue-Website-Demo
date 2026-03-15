<?php include "../includes/Bootstrap.php" ?>
<?php include "Session_Timeout.php"?>
<?php include "../src/Class_Computer.php"?>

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

                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="Wishlist.php">Wishlist</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="Logout.php"><font color = #CC0000>Logout</font></a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
</head>

<body style="background-color: #3d3d3d;">
    <div align="center">
        <div style="width:800px">

        <br>
        <font color = #ffffff size="6"><p><u>Your Wishlist:</u></p></font>

        <?php 

			if(!isset($_SESSION)) 
			{
				session_start();
			}

			if(!isset($_SESSION['USER_ID']))
			{
				header("Location: ../Login.php");
				exit;
			}

            $favorite_computers = Computer::Read_Favorite_Computers($_SESSION['USER_ID']);

            if(!empty($favorite_computers))
            {
                Computer::Display($favorite_computers);
            }
            else
            {
                echo "<font color = #ffffff>Your wishlist is empty...</font>";
                echo "<br>";
                echo '<a href="Search.php">Browse our items!';
            }

		?>

        </div>
    </div>
</body>