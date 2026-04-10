<?php
$mysqli = new mysqli("127.0.0.1","root","","fitnes1");

if ($mysqli->connect_errno) {
    die("Ошибка подключения: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error);
}