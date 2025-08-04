<?php
if (!isset($_SESSION['username']))
{
echo "<meta http-equiv='refresh' content='1;url=../index.php'>";
exit;
}
?>