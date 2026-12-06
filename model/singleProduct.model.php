<?php
class singleProductModel extends ParentModel
{
    public function insertCart($tell , $pid)
    {
        $insert= "insert into `sabad` values(null ,'$tell','$pid')";
        $this->conn->query($insert);
        header("location:index.php?page=singleProduct&&id=$pid");
    }
    public function getname($id)
    {
        $select = "select * from `product` where id = '$id'";
        $rows= $this->conn->query($select);
        if($rows->num_rows>0)
            {
                $row = $rows->fetch_assoc();
                return $row["name"];
            }
    }
    public function getimage($id)
    {
        $select = "select * from `product` where id = '$id'";
        $rows= $this->conn->query($select);
        if($rows->num_rows>0)
            {
                $row = $rows->fetch_assoc();
                return $row["image"];
            }
    }
    public function getprice($id)
    {
        $select = "select * from `product` where id = '$id'";
        $rows= $this->conn->query($select);
        if($rows->num_rows>0)
            {
                $row = $rows->fetch_assoc();
                return $row["price"];
            }
    }
     public function getdescription($id)
    {
        $select = "select * from `product` where id = '$id'";
        $rows= $this->conn->query($select);
        if($rows->num_rows>0)
            {
                $row = $rows->fetch_assoc();
                return $row["description"];
            }
    }
}




?>