<?php
session_start();
session_destroy();
header("Location: ../sketsa/index.php");
exit;
?>
 