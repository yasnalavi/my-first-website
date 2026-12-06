<?php
class SignUpController
{
    private $model ;
    public function __construct($model)
    {
        $this->model= $model ;
    }
    public function insert()
    {
        $name = $_POST["name"];
        $tell = $_POST["tell"];
        $address = $_POST["address"];
        $pass = $_POST["pass"];
        $this->model->doInsert($name , $tell , $address , $pass) ;

    }
}



?>