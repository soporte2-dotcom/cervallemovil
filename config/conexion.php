<?php

switch ($cone) {

  case "planta":

    $serverName = "192.168.16.8\BDACOPI";
    $conecctionInfo = array("Database"=>"PLANTABK20250520","UID"=>"sa","PWD"=>"3.1416.asd*","CharacterSet"=>"UTF-8");
    $con = sqlsrv_connect($serverName,$conecctionInfo);

  break;

   case "planta_frigopork":

    $serverName = "192.168.50.216\sqlexpress";
    $conecctionInfo = array("Database"=>"PLANTA_FRIGOPORKBK20250225","UID"=>"sa","PWD"=>"3.1416.asd*","CharacterSet"=>"UTF-8");
    $con = sqlsrv_connect($serverName,$conecctionInfo);

   break;

   
  default:
    echo "No escogio";
}

?>