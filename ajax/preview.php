<?php
if(!$_POST['message']) { die('ERROR PROVOCADO POR EL USUARIO'); }
include('../config.php');
include('../functions.php');
echo bbcode(urldecode($_POST['message']));
?>