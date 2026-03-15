<?php include "../includes/Bootstrap.php" ?>
<?php include "Session_Timeout.php"?>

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
                        <a class="nav-link active" aria-current="page" href="Home.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="Search.php">Browse/Search</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="Wishlist.php">Wishlist</a>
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

            echo "<br>";
            echo '<div class="alert alert-dark" role="alert">';
			echo '<font color=#000000 size="6"> Hello '.$_SESSION['USERNAME'].'!';
            echo "<br>";
            echo '<font color=#000000 size="6"> Welcome to our website!';
            echo "</div>";

		?>

        <div id="carouselExampleIndicators" class="carousel slide">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="./Images/Cover1.jpg" class="d-block w-100">
            </div>
            <div class="carousel-item">
            <img src="./Images/Cover2.jpg" class="d-block w-100">
            </div>
            <div class="carousel-item">
            <img src="./Images/Cover3.jpg" class="d-block w-100">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
        </div>

        <br>

        <p><font color=#ffffff size="6"><u>🔥Most Popular Items!🔥</u></font></p>

        <div class="row">

            <div class="col-md-4">
            <div class="card">
                <img src="./Images/Computers/MSI1.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                <h5 class="card-title"><font color = #14cbe3><u>MSI Codex R2C Gaming Desktop</u></font></h5>
                </div>
                <ul class="list-group list-group-flush">
                <li class="list-group-item fs-6">Intel Core i7-14700F</li>
                <li class="list-group-item fs-6">GeForce RTX 4060</li>
                <li class="list-group-item fs-6">32GB RAM</li>
                <li class="list-group-item fs-6">2TB SSD Storage</li>
                <li class="list-group-item fs-6">1699.99$</li>
                </ul>
                <div class="card-body">
                <a href="details.php?ID=1" class="btn btn-primary">View More Details</a>
                </div>
            </div>
            </div>

            <div class="col-md-4">
            <div class="card">
                <img src="./Images/Computers/Acer1.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                <h5 class="card-title"><font color = #14cbe3><u>Acer Nitro 60 Gaming Desktop</u></font></h5>
                </div>
                <ul class="list-group list-group-flush">
                <li class="list-group-item fs-6">AMD Ryzen 7 7700</li>
                <li class="list-group-item fs-6">GeForce RTX 4060 Ti</li>
                <li class="list-group-item fs-6">16GB RAM</li>
                <li class="list-group-item fs-6">1TB SSD Storage</li>
                <li class="list-group-item fs-6">1799.99$</li>
                </ul>
                <div class="card-body">
                <a href="details.php?ID=4" class="btn btn-primary">View More Details</a>
                </div>
            </div>
            </div>

            <div class="col-md-4">
            <div class="card">
                <img src="./Images/Computers/MSI_Laptop.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                <h5 class="card-title"><font color = #14cbe3><u>MSI Raider GE68HX Gaming Laptop 16"</u></font></h5>
                </div>
                <ul class="list-group list-group-flush">
                <li class="list-group-item fs-6">Intel Core i9-13950HX</li>
                <li class="list-group-item fs-6">GeForce RTX 4060</li>
                <li class="list-group-item fs-6">32GB RAM</li>
                <li class="list-group-item fs-6">1TB SSD Storage</li>
                <li class="list-group-item fs-6">1799$</li>
                </ul>
                <div class="card-body">
                <a href="details.php?ID=10" class="btn btn-primary">View More Details</a>
                </div>
            </div>
            </div>
    
        </div>

        <br>

    </div>
</body>