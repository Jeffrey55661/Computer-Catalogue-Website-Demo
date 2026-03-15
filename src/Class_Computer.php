<?php
include_once "Database_PDO.php";
include "Class_Favorite.php";
include "Class_Ratings.php";
//self:: (static in the same class)

class Computer{

	private static $database;

	//----------------------------------------------------------------------------------

	private static function Initialize_Database(){

		global $Database_Name;

		if(!isset(self::$database))
        {
			self::$database = new Database_PDO($Database_Name); //or ('computer_db')
		}
	}

    //----------------------------------------------------------------------------------

	public static function Read_Columns($column){

		self::Initialize_Database();

		try 
		{
			$query = "SELECT DISTINCT $column FROM computer;";

			$connection = self::$database->Get_Connection();
			$stmt = $connection->prepare($query);
			$stmt->execute();

			$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

			//extracting the values
			$array = array();
			$index = 0;
			foreach ($result as $row) {
				$array[$index] = $row["$column"];
				$index++;
			}
			//print_r($array);
			return $array;
		} 
		catch(PDOException $exception) 
		{
			echo "Query Failed: ".$exception->getMessage();
		}
	}

	//----------------------------------------------------------------------------------

    public static function Read_Computers($brand = null, $type = null)
	{
        
		$query = "SELECT * FROM Computer";
        
        if($brand != null)
        {
			$query .= " WHERE Brand = '$brand' ";
            
			if($type != null)
            {
				$query .= " AND Type = '$type' ";
			}
		}
        else
        {
			if($type != null)
            {
				$query .= " WHERE Type = '$type' ";
			}
		}
		
		try
		{
			self::Initialize_Database();

			$connection = self::$database->Get_Connection();
			$stmt = $connection->prepare($query);
			$stmt->execute();
			$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

			return $result;
		}
		catch(PDOException $exception)
		{
			echo "Query Failed: ".$exception->getMessage();
		}
	}

    //----------------------------------------------------------------------------------

    public static function Search_Computers($keyword)
	{
        
		$query = "SELECT * FROM Computer WHERE Name LIKE '%$keyword%'";
		
		try
		{
			self::Initialize_Database();

			$connection = self::$database->Get_Connection();
			$stmt = $connection->prepare($query);
			$stmt->execute();
			$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

			return $result;
		}
		catch(PDOException $exception)
		{
			echo "Query Failed: ".$exception->getMessage();
		}
	}

    //----------------------------------------------------------------------------------

	public static function Read_Favorite_Computers($user_id)
	{	
		try
		{
			$query = "SELECT * FROM Favorite , Computer";
			$query .=" WHERE Favorite.Computer_ID = Computer.Computer_ID AND Favorite.User_ID = ?";
			self::Initialize_Database();
			$connection = self::$database->Get_Connection();
			$stmt = $connection->prepare($query);
			$stmt->bindParam(1, $user_id);
			$stmt->execute();
			$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

			return $result;
		}
		catch(PDOException $exception)
		{
			echo "Query Failed: ".$exception->getMessage();
		}
	}

	//----------------------------------------------------------------------------------

	//Display Computers
	public static function Display($array){
		foreach($array as $key => $value)
		{
			echo '<div class="card mb-3 mt-3" style="width:500px">';
			echo '<div class="card-body">';
			echo '<div class="row">';

			//Computer image
			echo '<div class="col-md-6">';
			echo '<img src="./Images/Computers/'.$value["Image"]." \" height = 'auto' width = '200px' >";
			echo '</div>';//End of Column1 

			//Computer details
			echo '<div class="col-md-5">';
			echo "<font color = #14cbe3><h6><u>";
			echo $value["Name"];
			echo "</u></font></h6>";
			echo "<h6>".$value["CPU"]."</h6>";
            echo "<h6>".$value["GPU"]."</h6>";
            echo "<h6>".$value["RAM"]." RAM</h6>";
            echo "<h6>".$value["Storage"]." SSD Storage</h6>";
			echo "<h6>".$value["Price"]."$</h6>";

			$rating = Ratings::Get_AVG_Rating($value["Computer_ID"]);
			Ratings::Display_Stars($rating);
			echo "<br>";

			echo "<a href='details.php?ID=".$value["Computer_ID"]."'>View more details >>> </a>";
			echo '</div>';//End of Column2

			echo '</div>';//End of Row
			echo '</div>';//End of Card-Body
			echo '</div>';//End of Card
		}
	}


    //----------------------------------------------------------------------------------

	//Display Computers Details
	public static function Display_Details($row, $user_id = null)
	{
		echo '<div class="card mb-3 mt-3" style="width:950px">';
			echo '<div class="card-body">';
			echo '<div class="row">';

			//Computer image
			echo '<div class="col-md-6">';
            echo "<br>";
			echo '<img src="./Images/Computers/'.$row["Image"]." \" height = 'auto' width = '300px' >";
            if(!empty($user_id)) 
			{
                echo "<br>";
				$isFavorite = Favorites::Is_Favorite($user_id, $row["Computer_ID"]);
				Favorites::Display_Form($isFavorite);
			}
			echo '</div>';//End of Column1

			//Computer details
			echo '<div class="col-md-5" style="text-align: left;">';
                echo "<br>";
                echo "<font color = #CC0000><h6><font color = #000000> <b><u>Brand:</u></b> </font>".$row["Brand"]."</h6></font>";
				echo "<font color = #CC0000><h6><font color = #000000> <b><u>Model:</u></b> </font> ".$row["Name"]."</h6></font>";
				echo "<font color = #CC0000><h6><font color = #000000> <b><u>CPU:</u></b> </font>".$row["CPU"]."</h6></font>";
				echo "<font color = #CC0000><h6><font color = #000000> <b><u>GPU:</u></b> </font>".$row["GPU"]."</h6></font>";
				echo "<font color = #CC0000><h6><font color = #000000> <b><u>RAM:</u></b> </font>".$row["RAM"]."</h6></font>";
				echo "<font color = #CC0000><h6><font color = #000000> <b><u>Storage:</u></b> </font>".$row["Storage"]."</h6></font>";
				echo "<font color = #CC0000><h6><font color = #000000> <b><u>Price:</u></b> </font>".$row["Price"]."$</h6></font>";
                echo "<font color = #CC0000><h6><font color = #000000> <b><u>Type:</u></b> </font>".$row["Type"]."</h6></font>";
                echo "<br>";
                echo "<font color = #000000><h6> <b><u>Details About this Computer:</u></b> ".$row["Details"]."</h6></font>";
			echo '</div>';//End of Column2

			echo '</div>';//End of Row
			echo '</div>';//End of Card-Body

			echo '<div class="card-footer">';
			echo '<div class="row">';

			echo '<div class="col-md-4">'; //Column 1: AVG rating
				echo "<font color = #CC0000><h6>Overall Rating:</h6></font>";
				$rating = Ratings::Get_AVG_Rating($row["Computer_ID"]);
				Ratings::Display_Stars($rating);
			echo '</div>';//End of Column 1

			echo '<div class="col-md-4">'; //Column 2: Form of rating
            if(empty($user_id)) 
			{
				echo '<a href="Login.php">Please Login to rate this item</a>';
			}
			if(!empty($user_id)) 
			{
				$user_rating = Ratings::Get_Rating($row["Computer_ID"], $user_id);
				echo "<font color = #CC0000><h6>";
				echo empty($user_rating) ? '<div style="margin-right: 100px;">Enter rating and comment:</div>' : '<div style="margin-right: 200px;">Your Rating:</div>';
				echo "</h6></font>";
				Ratings::Display_Form($user_rating);
			}
			echo '</div>';//End of Column 2

			echo '</div>';//End of Row
			echo '</div>';//End of Card-Footer

		echo '</div>';//End of Card
	}

	//----------------------------------------------------------------------------------

	public static function Get_Computer($computer_id)
	{

		$query = "SELECT * FROM Computer WHERE Computer_ID = ?";
		
		try
		{
			self::Initialize_Database();

			$connection = self::$database->Get_Connection();
			$stmt = $connection->prepare($query);
			$stmt->bindParam(1,$computer_id);
			$stmt->execute();
			$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

			return $result[0];
		}
		catch(PDOException $exception)
		{
			echo "Query Failed: ".$exception->getMessage();
		}
	}
	
}

?>