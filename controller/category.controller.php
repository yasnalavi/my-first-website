<?php
class CategoryController extends ParentController
{
    public function insert()
    {
        $name = $_POST["name"];
        $women_shirt = $_POST["women_shirt"];
        $women_bag = $_POST["women_bag"];
        $dors = $_POST["dors"];
        $boot = $_POST["boot"];
        $gift = $_POST["gift"];
        $sneakers = $_POST["sneakers"];
        $watch = $_POST["watch"];
        $ring = $_POST["ring"];
        $hat = $_POST["hat"];
        $glass = $_POST["glass"];
        $sesame = $_POST["sesame"];
        $this->model->doInsert($name , $women_shirt , $women_bag , $dors , $boot , $gift ,$sneakers , $watch , $ring , $hat , $glass , $sesame);
    }
}



?>