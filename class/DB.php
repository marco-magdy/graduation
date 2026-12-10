<?php

namespace app;

use mysqli;

class DB
{
    private string $username="root";
    private string $host ="localhost";
    private string $database="ia_project";
    private string $password="";
    public mysqli $connection;

public function __construct()
{
    $this->connection = new \mysqli(
        $this-> host,
        $this-> username,
        $this-> password,
        $this-> database
    );
} 

public function check ()
{if ($this->connection->connect_error == null) {
    return; 
} else {
    

}
}
}