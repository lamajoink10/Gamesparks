<?php
$reveived = $_POST['Skibidi'];
$msg = 'Doei doei!';
$textbestand = 'Html\Controllers\Info.txt';
$whatiwant = '|' . $reveived . '|' . 'user' . '|' . PHP_EOL;
file_put_contents('Info.txt', $whatiwant, FILE_APPEND);
header('Location:Meldingen/Index.php?bericht=' . $msg);
exit
?>