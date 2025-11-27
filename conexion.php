<?php
    #COMPONENTE REUTILIZABLE PARA NUESTROS MÓDULOS PHP
    $url='pgsql:host=localhost; dbname=ventasdbaqp';
    $user='postgres';
    $password='123';
    $cn=new PDO($url, $user, $password);
?>