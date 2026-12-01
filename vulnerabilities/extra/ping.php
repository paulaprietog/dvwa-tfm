<?php
// Escenario E03: entrada del usuario a la shell
$host = $_GET['host'];
echo shell_exec("ping -c 1 " . $host);
