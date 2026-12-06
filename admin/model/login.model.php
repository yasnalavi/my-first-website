<?php
class LoginModel extends ParentModel
{
    public function doLogin($user , $pass)
    {
        $select = "select * from `user` where email = '$user' and pass = '$pass' and type = 'admin'";
        $rows= $this->conn->query($select) ;
        if($rows->num_rows>0)
            {
                $row = $rows->fetch_assoc();
                $_SESSION["yasnaAdmin"] = $row["name"] ;
                header("location:index.php");
            }
            else
            {
                echo "<script> alert('نام کاربری یا رمز عبور نادرست است') ;</script>";
            }
    }
}



?>