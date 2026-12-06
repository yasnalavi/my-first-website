<?php
class SingleProductController extends ParentController
{
    public function insertCart()
    {
        $id= $_GET["id"];
        if(isset($_SESSION["usersite"]))
            {
                $tell = $_SESSION["usersite"];
                $pid = $_GET["id"];
                $this->model->insertCart($tell , $pid);
            }
            else
            {
                header("location:index.php?page=login");
            }
    }
}



?>