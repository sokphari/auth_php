<?php
    $con = mysqli_connect('localhost','root','','db_auth_pro');
    if(!$con){
        echo "Connention successfully";
    }