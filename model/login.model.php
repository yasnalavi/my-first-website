<?php
class LoginModel extends ParentModel
{
    public function doLogin($tell , $pass)
    {
        $select = "select * from `user` where tell= '$tell' and pass= '$pass' and type= 'user'";
        $rows= $this->conn->query($select);
        if($rows->num_rows>0)
            {
                $row = $rows->fetch_assoc();
                $_SESSION["usersite"] = $row["tell"];
                header("location:index.php?page=account");
            }
    }
}



?>