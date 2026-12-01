<?php
// Escenario E02: concatenación directa de entrada en una consulta SQL
$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM users WHERE user_id = '" . $id . "'");
