<?php

namespace App;

class Connection {

	public static function createConnection() //realiza conexão com o banco de dados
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
			//tratar erros
		}
	}
}

?>