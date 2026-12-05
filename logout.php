<?php
session_start();
session_unset();
session_destroy();

header("Location: /construction/index.php");
exit();
?>