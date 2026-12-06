<?php
session_start();
include("admin/config.php");
include("model/model.parent.php");
include("controller/controller.parent.php");
$page= isset($_GET["page"]) ? $_GET["page"] : null ;
if($page==null)
    {
        $modelFile= "model/model.php";
        $controllerFile= "controller/controller.php";
    }
    else
    {
        $modelFile= "model/$page.model.php";
        $controllerFile= "controller/$page.controller.php";
    }

include($modelFile);
include($controllerFile);
include("view/view.php");

$m= ucwords($page) ."Model";
$c= ucwords($page) ."Controller";
$config= new Config();
$model= new $m($config);
$controller= new $c($model);
$view = new View($model , $controller);
if(isset($_GET["action"]))
    {
        $controller->{$_GET["action"]}();
    }
$view->output($page);




?>