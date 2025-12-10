<?php

    $db_server = "localhost";
    $db_user = "root";
    $db_pass = "";
    $db_name = "community_service_platformdb";

    try{
        $conn = new mysqli($db_server, $db_user, $db_pass, $db_name);
    }
    catch(mysqli_sql_exception $e){
        echo "Could not Connect";
    }

?>