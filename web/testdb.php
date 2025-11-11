<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Tu código aquí
//
$dsn = 'mysql:host=azdb-lpc-server.mysql.database.azure.com;port=3306;dbname=pantheon;charset=utf8mb4';
$opt = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::MYSQL_ATTR_SSL_CA => '/var/www/html/lenguaje-mintic/ssl/azure-mysql-ca-bundle.pem', // RHEL
  PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => true,
];
new PDO($dsn, 'usrapliplcdb', 'PLC.dbConec2025', $opt);
echo "OK\n";
