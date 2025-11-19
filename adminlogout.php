<?php
session_start();//this is very necessary code will not work without

if(isset($_SESSION['adminusers_username'])){

    $_SESSION['adminusers_username'] = NULL;
    unset($_SESSION['adminusers_username']);

}

header("Location: welcomepage.php");
die;

?>
