<?php
include '../classes/User.php';

// create object
$user = new User;

// call the login function
$user->login($_POST);

/**
 * Note:
 * $_POST =['username' => 'john.smith', 'password' => '4%TW*^%$']
 */ 

?>