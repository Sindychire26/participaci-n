<?php
    #COMPONENTE REUTILIZABLE PARA NUESTROS MÓDULOS PHP
    $url='mysql:host=localhost; dbname=escuela';
    $user='root';
    $password='';
    $cn=new PDO($url, $user, $password);
?>