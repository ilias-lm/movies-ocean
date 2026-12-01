<?php

$host   = "localhost";
$port   = "3306";
$dbname = "movies-ocean";
$user   = "root";
$pass   = "";

try {
    $conn = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur : " . htmlspecialchars($e->getMessage()));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["e-mail"] ?? "");
    $password = trim($_POST["mdp"] ?? "");

    $sql  = "SELECT * FROM signup WHERE email = :email";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':email' => $email]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row && password_verify($password, $row['password'])) {
            session_start();
        $_SESSION['email']          = $row['email'];
        $_SESSION['username']       = $row['username'];
        $_SESSION['just_logged_in'] = true;

        if ($row['email'] === 'opapa@gmail.com') {
            header("Location: admin.php");
        } else {
            header("Location: home.php");
        }
        exit();
        }else{
            header("Location: Login.html?error=1");
            exit();
        }
    }
