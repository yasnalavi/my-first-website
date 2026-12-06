<?php
class CategoryModel extends ParentModel
{
    public function doInsert($name , $women_shirt , $women_bag , $dors , $boot , $gift ,$sneakers , $watch , $ring , $hat , $glass , $sesame)
    {
        $insert = "insert into `category` values(null ,'$name','$women_shirt','$women_bag','$dors','$boot','$gift','$sneakers','$watch','$ring','$hat','$glass','$sesame')";
        $this->conn->query($insert);
    }
}



?>