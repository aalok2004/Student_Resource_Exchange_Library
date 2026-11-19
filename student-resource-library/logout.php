<?php
require_once 'includes/functions.php';
 
// Clear the login data, issue a fresh session id, then show a confirmation message
$_SESSION = [];
session_regenerate_id(true);
flash('success', 'You have been logged out.');
redirect('index.php');
