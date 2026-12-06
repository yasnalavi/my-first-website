<?php
class ParentModel
{
    protected $conn ;
    public function __construct($config)
    {
        $this->conn = $config->conn ;
    }
    public function sabadnum()
    {
        if(isset($_SESSION["usersite"]))
            {
                $tell = $_SESSION["usersite"];
                $select = "select * from `sabad` where tell = '$tell'";
                $rows= $this->conn->query($select);
                return $rows->num_rows ;
            }
            else
            {
                return "0";
            }
    }
    public function getProductById($id , $prop)
    {
        $select = "select * from `product` where id = '$id'";
        $rows= $this->conn->query($select) ;
        $row= $rows->fetch_assoc();
        return $row[$prop];
    }
    public function getsabad()
    {
        if(isset($_SESSION["usersite"]))
            {
                $tell = $_SESSION["usersite"];
                $select = "select * from `sabad` where tell = '$tell'";
                $rows= $this->conn->query($select);
                if($rows->num_rows>0)
                    {
                        while($row = $rows->fetch_assoc())
                            {
                                echo 
                                '
                                <div class="wrapper">
                                        <div class="wrapper-item">
                                            <div class="wrapper-img">
                                                <img src="admin/'.$this->getProductById($row["pid"] , "image").'"
                                                    alt="img">
                                            </div>
                                            <div class="wrapper-content">
                                                <p class="text-black fs-3">'.$this->getProductById($row["pid"] , "name").'</p>
                                                <div class="price justify-content-start">
                                                    <p class="new-price">'.$this->getProductById($row["pid"] , "price").' تومان</p>
                                                </div>
                                            </div>
                                        </div>
                                        <span class="close-btn">
                                            <svg viewBox="0 0 10 10" fill="none" class="fill-current"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M9.7 0.3C9.3 -0.1 8.7 -0.1 8.3 0.3L5 3.6L1.7 0.3C1.3 -0.1 0.7 -0.1 0.3 0.3C-0.1 0.7 -0.1 1.3 0.3 1.7L3.6 5L0.3 8.3C-0.1 8.7 -0.1 9.3 0.3 9.7C0.7 10.1 1.3 10.1 1.7 9.7L5 6.4L8.3 9.7C8.7 10.1 9.3 10.1 9.7 9.7C10.1 9.3 10.1 8.7 9.7 8.3L6.4 5L9.7 1.7C10.1 1.3 10.1 0.7 9.7 0.3Z">
                                                </path>
                                            </svg>
                                        </span>
                                    </div>
                                ';
                            }
                    }
            }
    }
    public function getprice($id)
    {
        $select = "select * from `product` where id = '$id'";
        $rows = $this->conn->query($select);
        $row = $rows->fetch_assoc();
        return $row["price"];
    }
    public function getproductprice()
    {
        if(isset($_SESSION["usersite"]))
            {
                $tell = $_SESSION["usersite"];
                $select = "select * from `sabad` where tell = '$tell'";
                $rows = $this->conn->query($select);
                if($rows->num_rows>0)
                    {
                        $price = null ;
                        while($row= $rows->fetch_assoc())
                            {
                                $price = $price + (double)($this->getprice($row["pid"]));
                            }
                            return "جمع کل : " .number_format((double)$price). "تومان";
                    }
            }
    }
    public function getsabadpage()
    {
        if(isset($_SESSION["usersite"]))
            {
                $tell = $_SESSION["usersite"];
                $select = "select * from `sabad` where tell = '$tell'";
        $rows = $this->conn->query($select);
            while($row = $rows->fetch_assoc())
                {
                    $p = $this->conn->query("select * from product where id = '".$row["pid"]."'")->fetch_assoc();
                    
                    echo '<tr class="table-row ticket-row">
                            <td class="table-wrapper wrapper-product">
                                <div class="wrapper">
                                    <div class="wrapper-img">
                                        <img src="admin/'.$p["image"].'"
                                            alt="img">
                                    </div>
                                    <div class="wrapper-content">
                                        <p class="text-black fs-3 heading">'.$p["name"].'</p>
                                    </div>
                                </div>
                            </td>
                            <td class="table-wrapper">
                                <div class="table-wrapper-center">
                                    <p class="text-black fs-3 heading">'.number_format($p["price"]).' تومان</p>
                                </div>
                            </td>
                            <td class="table-wrapper">
                                <div class="table-wrapper-center">
                                    <div class="quantity">
                                        <span class="minus">
                                            -
                                        </span>
                                        <span class="number">1</span>
                                        <span class="plus">
                                            +
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="table-wrapper wrapper-total">
                                <div class="table-wrapper-center">
                                    <p class="text-black fs-3 heading">'.number_format($p["price"]).' تومان</p>
                                </div>
                            </td>
                            <td class="table-wrapper">
                                <div class="table-wrapper-center">
                                    <span>
                                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M9.7 0.3C9.3 -0.1 8.7 -0.1 8.3 0.3L5 3.6L1.7 0.3C1.3 -0.1 0.7 -0.1 0.3 0.3C-0.1 0.7 -0.1 1.3 0.3 1.7L3.6 5L0.3 8.3C-0.1 8.7 -0.1 9.3 0.3 9.7C0.7 10.1 1.3 10.1 1.7 9.7L5 6.4L8.3 9.7C8.7 10.1 9.3 10.1 9.7 9.7C10.1 9.3 10.1 8.7 9.7 8.3L6.4 5L9.7 1.7C10.1 1.3 10.1 0.7 9.7 0.3Z"
                                                fill="#AAAAAA"></path>
                                        </svg>
                                    </span>
                                </div>
                            </td>
                        </tr>';
                }
                
        
        }
    }
}



?>