<?php
class LoginController
{
    private $model ;
    public function __construct($model)
    {
        $this->model= $model ;
    }
    public function login()
    {
        $tell = $_POST["tell"];
        $pass = $_POST["pass"];
        $this->model->doLogin($tell , $pass);
    }
}




?>