<?php
require 'config.php';
session_destroy();
redirect('/libraryms/login.php');
?>
