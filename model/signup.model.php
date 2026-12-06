<?php
class SignUpModel extends ParentModel
{
    public function doInsert($name , $tell , $address , $pass)
    {
        $insert = "insert into `user` values(null , '$name','','$pass','$address','','','$tell','','user')";
        $this->conn->query($insert);
        header("location:index.php?page=login");
    }
}



?>