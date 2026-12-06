<?php
class LoginController
{
    protected $model ;
    public function __construct($model)
    {
        $this->model= $model ;
        $this->checkLogin();
    }
    public function checkLogin()
    {
        if(isset($_SESSION["yasnaAdmin"]))
            {
                header("location:index.php");
            }
    }
    public function login()
    {
        $user = $_POST["user"] ;
        $pass = $_POST["pass"] ;
        $this->model->doLogin($user , $pass);
    }
}



?>