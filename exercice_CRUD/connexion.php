<?php

	try {
		$pdo = new PDO('mysql:host=localhost;dbname=catalogue', 'root', '');
		$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	} catch (PDOExeption $e) {
		echo "Erreur de connexion : " . $e->getMessage;
	}

?>