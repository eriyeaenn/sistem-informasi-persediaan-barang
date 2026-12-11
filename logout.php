<?php require 'inc/core.php';logact('Logout');session_destroy();header('Location: login.php');
