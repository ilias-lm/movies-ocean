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
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $email    = trim($_POST["e-mail"] ?? "");
    $password = trim($_POST["mdp"] ?? "");
    $email = trim($_POST["e-mail"] ?? "");

if (!preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/i', $email)) {
    header("Location: signup.html?error=invalidemail");
    exit();
}

    if ($username === "" || $email === "" || $password === "") {
        header("Location: signup.html?error=empty");
        exit();
    }

    $checkSql  = "SELECT email FROM signup WHERE email = :email";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->execute([':email' => $email]);

    if ($checkStmt->fetch()) {
        header("Location: signup.html?error=exists");
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO signup
                (username, email, password)
                VALUES
                (:username, :email, :password)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
    ':username' => $username,
    ':email'    => $email,
    ':password' => $hashedPassword
]);

$_SESSION['email']              = $email;
$_SESSION['username']           = $username;
$_SESSION['just_logged_in']     = false;

if ($email === 'opapa@gmail.com') {
    header("Location: admin.php");
} else {
    header("Location: home.php");
}
exit();
}