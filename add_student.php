<?php 
session_start();
require "DB.php";

if(!isset($_SESSION['role']) || $_SESSION['role']!=='admin'){
    header("Location: index.html");
    exit;
}

/* 🔹 RÉCUPÉRER LES DONNÉES AVANT TOUT */
$prenom = $_POST["first_name"] ?? '';
$nom = $_POST["last_name"] ?? '';
$phone = $_POST["phone"] ?? '';
$date_naissance = $_POST["date_birth"] ?? '';
$filiere = $_POST["field"] ?? '';
$email = $_POST["email"] ?? '';
$password = $_POST["password"] ?? '';
$role = $_POST["role"] ?? 'student';
/* 🔹 MODE UPDATE */
if (isset($_POST['id'])) {

    $id = intval($_POST['id']);

    $sql = "UPDATE students
            SET first_name=?, last_name=?, phone=?, date_birth=?, field=?, email=?
            WHERE id=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssi",
        $prenom, $nom, $phone,
        $date_naissance, $filiere,
        $email, $id);

    $stmt->execute();


    // 🔹 Update role
    $stmtRole = $conn->prepare("UPDATE users SET role=? WHERE email=?");
    $stmtRole->bind_param("ss", $role, $email);
    $stmtRole->execute();


    /* 🔹 Mise à jour password si rempli */
    if (!empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmtPass = $conn->prepare("UPDATE users SET password=? WHERE email=?");
        $stmtPass->bind_param("ss", $hashed, $email);
        $stmtPass->execute();
    }

    header("Location: admin.php?updated=1");
    exit;
}

/* 🔹 MODE INSERT */



$sql1="INSERT INTO students(first_name , last_name , phone , date_birth , field , email  )
       VALUES (?,?,?,?,?,?)";

$stmt1=$conn->prepare($sql1);
$stmt1->bind_param("ssssss",$prenom ,$nom , $phone ,$date_naissance ,$filiere ,$email);
$stmt1->execute();

/* 🔹 Création user */
$hashed=password_hash($password , PASSWORD_DEFAULT);

$sql2="INSERT INTO users (email , password ,role) VALUES (? , ? ,?)";
$stmt2=$conn->prepare($sql2);
$stmt2->bind_param("sss", $email ,$hashed , $role);
$stmt2->execute();

header("Location: admin.php?success=1");
exit;
?>