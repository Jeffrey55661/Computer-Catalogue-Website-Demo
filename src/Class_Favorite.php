<?php

class Favorites{

    private static $database;

    private static function Initialize_Database()
    {

		global $Database_Name;

		if(!isset(self::$database))
        {
			self::$database = new Database_PDO($Database_Name); //or ('computer_db')
		}
	}

    public static function Is_Favorite($User_ID, $Computer_ID)
    {
        try
		{
			$query = "SELECT COUNT(*) FROM Favorite WHERE User_ID = ? AND Computer_ID = ?";

			self::Initialize_Database();
			$connection = self::$database->Get_Connection();
			$stmt = $connection->prepare($query);
			$stmt->bindParam(1, $User_ID);
            $stmt->bindParam(2, $Computer_ID);
			$stmt->execute();
			$result = $stmt->fetch(PDO::FETCH_ASSOC);

			return !empty($result['COUNT(*)']);
		}
		catch(PDOException $exception)
		{
			echo "Query Failed: ".$exception->getMessage();
		}
    }

    public static function ADD_Favorite($User_ID, $Computer_ID)
    {
        try
		{
			$query = "INSERT INTO Favorite VALUES (?,?)";

			self::Initialize_Database();
			$connection = self::$database->Get_Connection();
			$stmt = $connection->prepare($query);
			$stmt->bindParam(1, $User_ID);
            $stmt->bindParam(2, $Computer_ID);
			$stmt->execute();
		}
		catch(PDOException $exception)
		{
			echo "Query Failed: ".$exception->getMessage();
		}
    }

    public static function DELETE_Favorite($User_ID, $Computer_ID)
    {
        try
		{
			$query = "DELETE FROM Favorite WHERE User_ID = ? AND Computer_ID = ?";

			self::Initialize_Database();
			$connection = self::$database->Get_Connection();
			$stmt = $connection->prepare($query);
			$stmt->bindParam(1, $User_ID);
            $stmt->bindParam(2, $Computer_ID);
			$stmt->execute();
		}
		catch(PDOException $exception)
		{
			echo "Query Failed: ".$exception->getMessage();
		}
    }

    public static function Display_Form($isFavorite)
    {
        echo '<br>';
        echo '<form action="#" method="post">';
        echo '<input type="hidden" name="FavoriteForm" />';
        echo '<input type="checkbox" name="Favorite"';
        echo ($isFavorite) ? "checked" : "";
        echo ' onchange="this.form.submit();" />';
        echo ' <font color = #CC0000>Whishlist</font>';
        echo '</form>';
    }
}

?>