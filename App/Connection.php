<?php

namespace App;

class Connection {

	public static function createConnection() 
    {
		try {

			return new \PDO(
				"mysql:host=localhost;dbname=service_order;charset=utf8",
				"root",
				"" 
			);
			
		}
        catch (\PDOException $e) 
        {
			
		}
	}
}

?>