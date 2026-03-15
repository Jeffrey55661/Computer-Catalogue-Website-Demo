<?php
include_once "Database_PDO.php";

class Ratings{
	
	private static $database;
	
	private static function Initialize_Database()
    {
        global $Database_Name;

		if(!isset(self::$database))
        {
			self::$database = new Database_PDO($Database_Name); //or ('computer_db')
		}
	}
	
	public static function Get_Rating($Computer_ID, $user_ID)
    {
		try
        {		
			$query = "SELECT MIN(Stars) FROM Ratings WHERE Computer_ID = ? AND User_ID = ?";
			
			self::Initialize_Database();
			$connection = self::$database->Get_Connection();
			$statement = $connection->prepare($query);
			$statement->bindParam(1, $Computer_ID);
			$statement->bindParam(2, $user_ID);
			$statement->execute();
			
			$result = $statement->fetch(PDO::FETCH_ASSOC);
		
			if(empty($result))
            {
				return 0;
			}
			return $result['MIN(Stars)'];
				
		}
        catch(PDOException $e)
        {
			echo "Query Failed: ".$e->getMessage();
		}
	}
	public static function Set_Rating($User_ID, $Computer_ID, $stars, $comment = null)
	{
		try
        {
			$query = "INSERT INTO Ratings VALUES(?, ?, ?, ?)";
			self::Initialize_Database();
			$connection = self::$database->Get_Connection();
			$statement = $connection->prepare($query);
			
			$statement->bindParam(1, $User_ID);
			$statement->bindParam(2, $Computer_ID);
			$statement->bindParam(3, $stars);
			$statement->bindParam(4, $comment);
			
			$statement->execute();
			
		}
        catch(PDOException $e)
        {
			echo "Query Failed: ".$e->getMessage();
		}	
	}
	public static function Get_AVG_Rating($Computer_ID)
    {
		try
        {
			$query = "SELECT AVG(Stars) FROM Ratings WHERE Computer_ID = ?";
			
			self::Initialize_Database();
			$connection = self::$database->Get_Connection();
			$statement = $connection->prepare($query);
			$statement->bindParam(1, $Computer_ID);
			$statement->execute();
			
			$result = $statement->fetch(PDO::FETCH_ASSOC);
			
			return $result['AVG(Stars)'];
			
		}
        catch(PDOException $e)
        {
			echo "Query Failed: ".$e->getMessage();
		}	
	}
	
	public static function Display_Stars($rating)
	{
		$full_stars = floor($rating);
		$empty_stars = 5 - $full_stars;
		//display full Stars
		for($i =0; $i<$full_stars ; $i++)
        {
			echo '<i class="fa fa-star text-warning mt-2" style="font-size:22px;"></i>';
		}
		//display half Star
		if($rating - $full_stars >0)
        {
			echo '<i class="fa fa-star-half-o text-warning mt-2" style="font-size:22px;"></i>';
			$empty_stars--;
		}
		//display empty Stars
		for($i =0; $i<$empty_stars ; $i++)
        {
			echo '<i class="fa fa-star-o text-warning mt-2" style="font-size:22px;"></i>';
		}
	}
	
	public static function Display_Form($user_rating)
    {
		
		echo '<form action="#" method="post">';
		echo '<fieldset class="rating"';
		echo !empty($user_rating) ? " disabled >" : ">";
		
		echo '<input type="radio" name="Rating" id="star5" value="5" ';
		echo ($user_rating==5) ? " checked " : "";
		echo ' onchange="this.form.submit();" />';
		echo '<label for="star5" title="Excellent">5 stars</label> ';
		
		echo '<input type="radio" name="Rating" id="star4" value="4" ';
		echo ($user_rating==4) ? " checked " : "";
		echo ' onchange="this.form.submit();" />';
		echo '<label for="star4" title="Good">4 stars</label> ';
		
		echo '<input type="radio" name="Rating" id="star3" value="3" ';
		echo ($user_rating==3) ? " checked " : "";
		echo ' onchange="this.form.submit();" />';
		echo '<label for="star3" title="No Bad">3 stars</label> ';
		
		echo '<input type="radio" name="Rating" id="star2" value="2" ';
		echo ($user_rating==2) ? " checked " : "";
		echo ' onchange="this.form.submit();" />';
		echo '<label for="star2" title="Fair">2 stars</label> ';
		
		echo '<input type="radio" name="Rating" id="star1" value="1" ';
		echo ($user_rating==1) ? " checked " : "";
		echo ' onchange="this.form.submit();" />';
		echo '<label for="star1" title="Poor">1 star</label> ';
		echo '</fieldset>';
		echo "<br><br>";
		echo '<textarea name="Comment" rows="5" cols="40" ';
		echo !empty($user_rating) ? " disabled >" : ">";
		echo '</textarea>';
		echo '</form>';
	}
}
?>