<?php
session_start();

// Include the authentication logic file
include_once 'auth.php'; 

// Check if the user is not logged in
if (!isUserLoggedIn()) {
    // Redirect to the login page
    $navbar = 'loggedout';
    exit();
}else{
    $navbar = 'loggedin';
}