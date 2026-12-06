<?php
class Controller extends ParentController
{
    public function insert()
    {
        $name = $_POST["name"];
        $category = $_POST["category"];
        $brand = $_POST["brand"];
        $price = $_POST["price"];
        $stock = $_POST["stock"];
        $color = $_POST["color"];
        $fabric = $_POST["fabric"];
        $size = isset($_POST["size"]) ? $_POST["size"] : "free";
        $description = $_POST["description"];
        if(!$_FILES["image"]["error"])
            {
                if(!file_exists("upload/"))
                    {
                        mkdir("upload");
                    }
                    move_uploaded_file($_FILES["image"]["tmp_name"] ,"upload/". $_FILES["image"]["name"]);
                    $image = "upload/". $_FILES["image"]["name"] ;
                    $this->model->doInsert($name , $category , $brand , $price , $stock , $color , $fabric , $size , $description , $image) ;
            }
    }
}


?>