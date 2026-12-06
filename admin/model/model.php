<?php
class Model extends ParentModel
{
    public function doInsert($name , $category , $brand , $price , $stock , $color , $fabric , $size , $description , $image)
    {
        $insert = "insert into `product` values(null , '$name','$category','$brand','$price','$stock','$color','$fabric','$size','$description','$image','1')";
        $this->conn->query($insert);
    }
}




?>