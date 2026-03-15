<?php include "../includes/Bootstrap.php" ?>
<?php include "../src/Class_Computer.php"?>
<?php include "../src/Class_Sorting.php"?>
<?php include "Session_Timeout.php"?>

<script>
function updateSearchBy()
{
	document.getElementById("search_By_check").checked = true;
}
</script>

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
                        <a class="nav-link active" aria-current="page" href="Search.php">Browse/Search</a>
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

<br>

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

            $Computer_Array = Computer::Read_Computers();

            $cookie_radio = "Sort_Radio".$_SESSION['USER_ID'];
			$cookie_brand = "Sort_Brand".$_SESSION['USER_ID'];
			$cookie_type = "Sort_Type".$_SESSION['USER_ID'];
			$cookie_sort = "Sort_By".$_SESSION['USER_ID'];

			$expiration = time() + (60*60*24*365); //1 year

            $checked = 0;
            $selected_brand = "NONE";
            $selected_type = "NONE";
            $selected_sort = 0;

            if (isset($_COOKIE[$cookie_radio])) 
			{
				$checked = $_COOKIE[$cookie_radio];
				if ($checked == 1)
				{
					if (isset($_COOKIE[$cookie_brand]))
					{
						$selected_brand = $_COOKIE[$cookie_brand];
					}
						
					if (isset($_COOKIE[$cookie_type])) 
					{
						$selected_type = $_COOKIE[$cookie_type];
					}
				}
			}

            if (isset($_COOKIE[$cookie_sort])) 
			{
				$selected_sort = $_COOKIE[$cookie_sort];
			}

            if(isset($_POST["Submit"]))
            {
                $checked = $_POST["Search"];
                setcookie($cookie_radio, $checked, $expiration);

                if($checked == 1)
                {
                    $selected_brand = $_POST["Brand"];
                    setcookie($cookie_brand, $selected_brand, $expiration);

                    $selected_type = $_POST["Type"];
                    setcookie($cookie_type, $selected_type, $expiration);
                }
                $selected_sort = $_POST["Sort"];
                setcookie($cookie_sort, $selected_sort, $expiration);
            }

            if(isset($_POST["Reset"])) 
            {
                $checked = 0;
                $selected_brand = "NONE";
                $selected_type = "NONE";
                $selected_sort = 0;
            }

		    ?>

            <!----------------------- Search Computer Name ----------------------->
            <form method="post" action="#">
                <div class="input-group mb-3">
                    <input type='text' class='form-control' name='Keyword' placeholder="Search Computer Name" required>
                    <div class="input-group-append">
                        &nbsp;
                        <button class="btn btn-outline-light" type="submit" name="Search_Keyword">Search</button>
                    </div>
                </div>
            </form>

            <!----------------------- Advanced Searching ----------------------->
            <button class="btn btn-outline-light" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">Advanced Searching</button>

            <div class="offcanvas offcanvas-end bg-dark text-white" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasRightLabel" style='text-decoration: underline'>Advanced Searching</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                <form action ='#' method = 'post'>

                    <!----------------------- Search All ----------------------->
                    <input type="radio" name="Search" value="0" <?php if($checked == 0) {echo "checked";} ?>>
                    Search All Computers

                    <br><br>

                    <!----------------------- Search by Brand ----------------------->
                    <input type="radio" name="Search" id="search_By_check" value = "1" <?php if($checked == 1) {echo "checked";} ?> style="display: none;">
                    Search by Brand:
                    <select name="Brand" onChange="updateSearchBy()">
                        <option value= "NONE"> Not Selected...</option>
                        <?php 
                            $array_brands = Computer::Read_Columns("Brand");
							$count = count($array_brands);
							
							for($i=1; $i <= $count; $i++)
                            {	
								echo "<option value= ".$array_brands[$i-1];
								if($selected_brand == $array_brands[$i-1]) {echo " selected";}
								echo " >". $array_brands[$i-1];
								echo "</option>";
							}
						?>
                    </select>
                    <br><br>

                    <!----------------------- Search by Type ----------------------->
                    Search by Type:
                    <select name="Type" onChange="updateSearchBy()">
                        <option value= "NONE"> Not Selected...</option>
                        <?php 
							$array_types = Computer::Read_Columns("Type");
							$count = count($array_types);
							
							for($i=1; $i <= $count; $i++)
                            {
								echo "<option value= ".$array_types[$i-1];
								if($selected_type == $array_types[$i-1]) {echo " selected";}
								echo " >". $array_types[$i-1];
								echo "</option>";
							}
						?>
                    </select>
                    <br><br>

                    <!----------------------- Sort ----------------------->
                    <font color=#ffffff>Sort By: </font>
				    <select name="Sort">
				    <option value=0 <?php if($selected_sort == "0") {echo "selected";}?>>Not Sorted...</option>
				    <option value=1 <?php echo $selected_sort == 1?"selected" : ""?>>Name</option>
				    <option value=2 <?php echo $selected_sort == 2?"selected" : ""?>>Price High..Low</option>
				    <option value=3 <?php echo $selected_sort == 3?"selected" : ""?>>Price Low..High</option>	
				    <option value=4 <?php echo $selected_sort == 4?"selected" : ""?>>RAM High..Low</option>
				    <option value=5 <?php echo $selected_sort == 5?"selected" : ""?>>RAM Low..High</option>	
				    <option value=6 <?php echo $selected_sort == 6?"selected" : ""?>>Storage High..Low</option>
				    <option value=7 <?php echo $selected_sort == 7?"selected" : ""?>>Storage Low..High</option>	
				    </select>
                    <br><br>

                    <!----------------------- Submit ----------------------->
                    <input type='submit' name='Submit' class="btn btn-outline-light" value="Apply">

                    <br><br>

                    <!----------------------- Reset All Options ----------------------->
                    <input type='submit' name='Reset' class="btn btn-outline-danger" value="Reset Searching Options">

                </form>
                </div>
            </div>

            <br><br>

            <?php

            if (isset($_POST["Search_Keyword"])) 
            {
                $keyword = $_POST["Keyword"];
                $result = Computer::Search_Computers($keyword);
                Computer::Display($result);
            }

            if(isset($_POST["Submit"]))
            {
                $data = Computer::Read_Computers();
                $selected_brand = $_POST["Brand"];
                $selected_type = $_POST["Type"];
                
                if($checked == 0)
                {
                    $data = Computer::Read_Computers();
                }

                else
                {
                    if($selected_brand != "NONE" && $selected_type != "NONE"){
                        $data = Computer::Read_Computers($selected_brand, $selected_type);
                    }
                    if($selected_brand == "NONE" && $selected_type != "NONE"){
                        $data = Computer::Read_Computers(null, $selected_type);
                    }
                    if($selected_brand != "NONE" && $selected_type == "NONE"){
                        $data = Computer::Read_Computers($selected_brand);
                    }
                }

                if(isset($_POST["Sort"])) 
                {
                    Switch($_POST["Sort"])
                    {
                        case 1: usort($data, Sorting::Sort_Builder_Str_Inc("Name")); //ksort($data);
                        break;
                        case 2: Sorting::Sort_By_Price_Dec($data);
                        break;
                        case 3: Sorting::Sort_By_Price_Inc($data);
                        break;
                        case 4: usort($data, Sorting::Sort_Builder_Nbr_Dec("RAM"));
                        break;
                        case 5: usort($data, Sorting::Sort_Builder_Nbr_Inc("RAM"));
                        break;
                        case 6: usort($data, Sorting::Sort_Builder_Nbr_Dec("Storage"));
                        break;
                        case 7: usort($data, Sorting::Sort_Builder_Nbr_Inc("Storage"));
                        break;
                    }
                }

                if(Count($data) == 0)
                {
                    echo "<font color=#CC0000> There are no available computers from your options.</font>";
                }

                else
                {
                    Computer::Display($data);
                }
            }

            if (!isset($_POST["Submit"]) && !isset($_POST["Search_Keyword"]))
            {
                Computer::Display($Computer_Array);
            }

            ?>

        </div>
    </div>
</body>