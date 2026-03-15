<?php include "../includes/Bootstrap.php" ?>
<?php include "Session_Timeout.php"?>
<?php include "../src/Class_Computer.php"?>
<?php include "../src/Class_Sorting.php"?>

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
                        <a class="nav-link" aria-current="page" href="Wishlist.php">Wishlist</a>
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

            if (isset($_GET['ID']))
            {
                $User_ID = $_SESSION['USER_ID'];
                $Computer_ID = $_GET['ID'];
            }

            if (isset($_POST["Rating"]))
			{
				$stars = $_POST["Rating"];
				$comment = $_POST["Comment"];
				Ratings::Set_Rating($User_ID, $Computer_ID, $stars, $comment);
			}

            if (isset($_POST["FavoriteForm"]))
			{

				if (isset($_POST["Favorite"]))
				{
					Favorites::ADD_Favorite($User_ID, $Computer_ID);
                    
                    echo '<br>';
                    echo '<div class="alert alert-warning alert-dismissible fade show" role="alert" style="width: 950px; height: 55px;">';
                    echo '<strong>❤️ Item successfully added to wishlist!</strong>';
                    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                    echo '</div>';
				}
				else
				{
					Favorites::DELETE_Favorite($User_ID, $Computer_ID);

                    echo '<br>';
                    echo '<div class="alert alert-warning alert-dismissible fade show" role="alert" style="width: 950px; height: 55px;">';
                    echo '<strong>❌ Item removed from wishlist!</strong>';
                    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                    echo '</div>';
				}
			}

			$computer = Computer::Get_Computer($Computer_ID);
            Computer::Display_Details($computer, $User_ID);

		?>

        </div>
    </div>
</body>