<?php
class Config
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db = "yasna";
    public $conn ;
    public function __construct()
    {
        $this->conn= new mysqli($this->host , $this->user , $this->pass , $this->db);
    }
}



?>