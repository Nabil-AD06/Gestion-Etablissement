<?php
session_start();
require "DB.php";

// Sécurité : seul admin peut supprimer
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.html");
    exit;
}

// Vérifier si ID existe
if (isset($_GET['id'])) {

    $id = intval($_GET['id']); // sécuriser l'id

    // 1️⃣ Récupérer l'email de l'étudiant
    $stmt = $conn->prepare("SELECT email FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($student = $result->fetch_assoc()) {

        $email = $student['email'];

        // 2️⃣ Supprimer dans students
        $stmt1 = $conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt1->bind_param("i", $id);
        $stmt1->execute();

        // 3️⃣ Supprimer dans users
        $stmt2 = $conn->prepare("DELETE FROM users WHERE email = ?");
        $stmt2->bind_param("s", $email);
        $stmt2->execute();
    }
}

// Retour vers admin
header("Location: admin.php?deleted=1");
exit;
?>