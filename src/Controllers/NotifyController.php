<?php
require_once(__DIR__ . '/../Models/Notify.php');
require_once(__DIR__ . '/../Core/CSRF.php');

class NotifyController extends Notify{



public function changeStatus(){
    CSRF::validateCsrfToken();
    $this->setStatus(trim($_POST['status']));
    if($this->change_status()){
        $_SESSION['message'] = ['msg' => 'Notification status changed', 'status' => 'success'];
        redirect('/notification');
    }
}


public function changeMainReceiver(){
     CSRF::validateCsrfToken();
    $this->setMainReceiver(trim($_POST['main_receiver']));
    if($this->change_main_receiver()){
        $_SESSION['message'] = ['msg' => 'Main receiver updated', 'status' => 'success'];
        redirect('/notification');
    }
}


public function changeCCReceiver(){
    CSRF::validateCsrfToken();
    $this->setCCReceiver(trim($_POST['cc_receiver']));
    if($this->change_cc_receiver()){
        $_SESSION['message'] = ['msg' => 'Other receivers updated', 'status' => 'success'];
        redirect('/notification');
    }
}

}
?>