<?php
require_once "config.php";

function conectar() {
    $cn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($cn->connect_error) {
        die("Error de conexión");
    }
    return $cn;
}
