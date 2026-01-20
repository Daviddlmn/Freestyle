<?php
require_once "../funciones/funciones.php";
cerrarSesion();

echo "<script> alert('Has cerrado sesión')</script>";
header("refresh:0; url='../index.php'");
