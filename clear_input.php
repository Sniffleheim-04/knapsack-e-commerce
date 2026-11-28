<?php
session_start();

unset($_SESSION['form_data']);
unset($_SESSION['selectedItems']);
unset($_SESSION['selectedTypes']);
unset($_SESSION['totalPrice']);

header("Location: index.php");
exit;