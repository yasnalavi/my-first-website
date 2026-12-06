<?php
class View
{
    private $model ;
    private $controller ;
    public function __construct($model , $controller)
    {
        $this->model = $model ;
        $this->controller = $controller ;
    }
    public function output($page)
    {
        if($page==null)
            {
                include("includes/mainindex.php");
            }
            else
            {
                include("includes/$page.php");
            }
    }
}





?>