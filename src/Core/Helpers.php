<?php 

function redirect($url){
        header('Location:'.$url);
        exit();
    }



function message($msg = "", $status = 'success') {
    // Map Bootstrap 'danger' to SweetAlert's 'error'
   $_SESSION['message'] = ["msg" => $msg, "status" => $status];
}


function clear_message(){
    unset($_SESSION['message']);
}
