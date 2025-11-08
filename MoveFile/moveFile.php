<?php
    date_default_timezone_set("Asia/phnom_Penh");
    function Movefile($name){
        $image = date('y-m-d-h-i-s').'_'.$_FILES[$name]['name'];
        $tmp_name = $_FILES["$name"]["tmp_name"];
        $path ='../public/image/'.$image;
        move_uploaded_file($tmp_name,$path);
        return $image;
    }
?>