<?php
require_once __DIR__.'/config.php';
$dbFile=__DIR__.'/../database/sadida.sqlite';
try { $pdo=new PDO('sqlite:'.$dbFile); $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC); }
catch(PDOException $e){ http_response_code(500); exit('DB connection error. Check PDO SQLite and local DB setup.'); }
