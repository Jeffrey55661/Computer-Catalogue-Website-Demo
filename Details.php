<?php include "includes/Bootstrap.php" ?>
<?php include "src/Class_Computer.php"?>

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
                        <a class="nav-link" aria-current="page" href="Home.php">Home</a>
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

<body style="background-color: #3d3d3d;">
    <div align="center">
        <div style="width:800px">

        <?php

        if (isset($_GET['ID']))
        {
            $Computer_ID = $_GET['ID'];
            $computer = Computer::Get_Computer($Computer_ID);
            Computer::Display_Details($computer);
        }

        ?>

        </div>
    </div>
</body>