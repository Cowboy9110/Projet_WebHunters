<?php
// connexion a la bdd avec pdo
$pdo = new PDO('mysql:host=localhost;dbname=game_corner;charset=utf8mb4', 'gc_user', '***MOT-DE-PASSE-RETIRE***');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
