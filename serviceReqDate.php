<?php
    include 'database.php';

    if(isset($_GET['deleteid'])){
        $id = $_GET['deleteid'];
        
        $sql = "DELETE FROM service_request WHERE id = $id";
        $result = mysqli_query($conn, $sql);
        if($result){
            header('Location: serviceReqDate.php');
        }
        else{
            die(mysqli_error($conn));
        }
    }
?>