<?php
session_start();
require "DB.php";
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("location: login.php");
    exit;
}
// 🔹 récupérer email connecté
$email = $_SESSION['email'];

// 🔹 récupérer données étudiant
$stmt = $conn->prepare("select * from students where email = ? ");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

//==============
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $phone = $_POST['phone'];
    $field = $_POST['field'];
    $mail = $_POST['email'];
    $date_birth = $_POST['date_birth'];
    $stmtUpdate = $conn->prepare("UPDATE students SET first_name=?, last_name=?,
        phone=? , field=? , email=? , date_birth=?
        WHERE email=?");
    $stmtUpdate->bind_param(
        "sssssss",
        $first_name,
        $last_name,
        $phone,
        $field,
        $mail,
        $date_birth,
        $email
    );
    $stmtUpdate->execute();
    header("Location: student.php");
    exit;
}
//==============
if (!$student) {
    echo "Student not found.";
    exit;
}

?>

<!Doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Student Informations</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header class="topbar">
        <div>
            <strong><span style="color=black;">👤
                    <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?>
                    | Profil<a href="login.php"> | Acceuil</a> </span>
            </strong>
        </div>
    </header>
    <?php if (!isset($_GET['edit'])): ?>
        <!-- 🔹 MODE AFFICHAGE NORMAL -->
        <div class="ctn">
            <div class="profile">
                <p><strong>First name : </strong> <?= htmlspecialchars($student['first_name']) ?></p>
                <p><strong>Last name : </strong> <?= htmlspecialchars($student['last_name']) ?></p>
                <p><strong>Date of birth : </strong> <?= htmlspecialchars($student['date_birth']) ?></p>
                <p><strong>Phone number : </strong> <?= htmlspecialchars($student['phone']) ?></p>
                <p><strong> Field : </strong> <?= htmlspecialchars($student['field']) ?></p>
                <p><strong>Email : </strong> <?= htmlspecialchars($student['email']) ?></p>

                <a href="student.php?edit=1" class="modify">📝 Modify</a>
            </div>
        </div>
    <?php else: ?>
        <!-- 🔹 MODE EDIT -->
        <div class="modal">
            <div class="modal-card">
                <form method="POST">
                    <input type="text" name="first_name" value="<?= htmlspecialchars($student['first_name']) ?>" required>
                    <input type="text" name="last_name" value="<?= htmlspecialchars($student['last_name']) ?>" required>
                    <input type="date" name="date_birth" value="<?= htmlspecialchars($student['date_birth']) ?>" required>
                    <input type="text" name="phone" value="<?= htmlspecialchars($student['phone']) ?>" required>
                    <select name="field" required>
                        <option value="">Choose your field</option>
                        <option value="Computer science" <?= ($student['field'] == 'Computer science') ? 'selected' : '' ?>>
                            Computer science</option>
                        <option value="Electrical engineering" <?= ($student['field'] == 'Electrical engineering') ? 'selected' : '' ?>>Electrical engineering
                        </option>
                        <option value="Industrial engineering" <?= ($student['field'] == 'Industrial engineering') ? 'selected' : '' ?>>Industrial engineering
                        </option>
                    </select>
                    <input type="text" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>

                    <button type="submit" class="btn-cancel">Save</button>
                    <a href="student.php" class="btn-cancel">Cancel</a>
                </form>
            </div>
        </div>
    <?php endif; ?>

</body>

</html>