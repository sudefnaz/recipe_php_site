<?php
if (!defined('DB_HOST')) {
    require_once 'config.php';
}


session_destroy();
redirect('index.php');
?>
