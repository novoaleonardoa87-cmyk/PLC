<?php
$host = 'azdb-lpc-server.mysql.database.azure.com';
$dbname = 'pantheon';
$user = 'usrapliplcdb';
$pass = 'PLC.dbConec2025';
$port = 3306;
$ssl_ca = '/var/www/html/lenguaje-mintic/ssl/azure-mysql-ca-bundle.pem';

$mysqli = mysqli_init();

// Activar SSL
mysqli_ssl_set($mysqli, NULL, NULL, $ssl_ca, NULL, NULL);

 if (!$mysqli->real_connect($host, $user, $pass, $dbname, $port, NULL, MYSQLI_CLIENT_SSL)) {
     die("Error de conexión: " . mysqli_connect_error());
     }

     echo "Conexión exitosa a MySQL usando mysqli con SSL";

     // Cerrar conexión
     $mysqli->close();
?>

