<?php
class ParentModel
{
    protected $conn ;
    public function __construct($config)
    {
        $this->conn = $config->conn ;
    }
}



?>