<?php
// XAMPP / localhost
$pdo = new PDO('mysql:host=localhost;dbname=COMP1841_CW;charset=utf8mb4', 'root', '');
// University I Drive: comment out the line above and uncomment the line below:
// $pdo = new PDO('mysql:host=mysql.cms.gre.ac.uk;dbname=mdb_username;charset=utf8mb4', 'username', 'password');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
