<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

session_destroy();
session_start();
setFlashMessage('global', 'با موفقیت خارج شدید.');
redirect('login.php');
