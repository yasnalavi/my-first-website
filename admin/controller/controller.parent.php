<?php
class ParentController
{
    protected $model ;
    public function __construct($model)
    {
        $this->model= $model ;
        $this->checkLogin();
    }
    public function checkLogin()
    {
        if(!isset($_SESSION["yasnaAdmin"]))
            {
                header("location:index.php?page=login");
            }
    }
}



?>