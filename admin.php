<?php
session_start();
require "DB.php";
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.html");
    exit;
}
// Flag pour afficher le formulaire
$showForm = isset($_GET['add']);

// Récupérer les étudiants
$result = $conn->query("SELECT * FROM students ORDER BY id DESC");
$editStudent = null;

if (isset($_GET['edit'])) {

    $id = intval($_GET['edit']);

    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $resultEdit = $stmt->get_result();
    $editStudent = $resultEdit->fetch_assoc();
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Student management</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>
    <header class="topbar">
        <div>
            <span> 👤 Admin | </span>
            <span> <a href="login.php">Acceuil </a></span>
        </div>
    </header>
    <main class="container">
        <h1>
            Students management
        </h1>
        <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
            <div class="alert">
                ✅ The Student Has Been Added
            </div>

        <?php endif; ?>
        <?php if (isset($_GET['updated'])): ?>
            <div class="alert-success">
                ✏️ Student updated successfully
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['deleted']) && $_GET['deleted'] == 1): ?>
            <div class="alert-delete">
                ❌ Student deleted successfully
            </div>
        <?php endif; ?>
        <a href="admin.php?add=1" class="stylebtn">➕ Add</a>
        <div class="card">
            <h2> Students Liste </h2>
            <table>
                <thead>
                    <tr>
                        <th>First name</th>
                        <th>Last name</th>
                        <th>Date of birth</th>
                        <th>Phone</th>
                        <th>filed</th>
                        <th>Email</th>
                        <th>Acrtion</th>
                    </tr>
                    </head>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['first_name']) ?></td>
                            <td><?= htmlspecialchars($row['last_name']) ?></td>
                            <td><?= htmlspecialchars($row['date_birth']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= htmlspecialchars($row['field']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td>
                                ❌ <a href="delete_student.php?id=<?= $row['id'] ?>"
                                    onclick="return confirm('Are u sure u wanna delete this student?')">
                                    Delete</a>
                                📝<a href="admin.php?edit=<?= $row['id'] ?>">Modify</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
    <?php if (isset($_GET['add']) || isset($_GET['edit'])): ?>
        <div class="modal">
            <div class="modal-card">
                <h3>Ajouter Étudiant</h3>

                <form action="add_student.php" method="post">
                    <?php if (isset($_GET['edit'])): ?>
                        <input type="hidden" name="id" value="<?= $editStudent['id'] ?>">
                    <?php endif; ?>
                    <input type="text" name="first_name" placeholder="First name"
                        value="<?= $editStudent['first_name'] ?? '' ?>" required>
                    <input type="text" name="last_name" placeholder="Last name"
                        value="<?= $editStudent['last_name'] ?? '' ?>" required>
                    <input type="tel" name="phone" placeholder="Phone number" value="<?= $editStudent['phone'] ?? '' ?>"
                        required>
                    <input type="date" name="date_birth" value="<?= $editStudent['date_birth'] ?? '' ?>" required>

                    <select name="field" required>
                        
                        <option value="Computer science" <?= (isset($editStudent['field']) && $editStudent['field'] == 'Computer science') ? 'selected' : '' ?>>Computer science</option>
                        <option value="Electrical engineering" <?= (isset($editStudent['field']) && $editStudent['field'] == 'Electrical engineering') ? 'selected' : '' ?>>Electrical engineering
                        </option>
                        <option value="Industrial engineering" <?= (isset($editStudent['field']) && $editStudent['field'] == 'Industrial engineering') ? 'selected' : '' ?>>Industrial engineering
                        </option>
                    </select>
                    <select name="role" required>
                        <option value="student" selected>Student</option>
                        <option value="admin">Admin</option>
                    </select>
                    <input type="email" name="email" placeholder="E-mail" value="<?= $editStudent['email'] ?? '' ?>"
                        required>
                    <input type="password" name="password" placeholder="New password (leave empty to keep current)">

                    <div class="modal-actions">
                        <a href="admin.php" class="btn-cancel">Cancel</a>
                        <button type="submit" class="btn-add">
                            <?= isset($_GET['edit']) ? 'Update' : 'Add' ?></button>
                    </div>
                </form>
            </div>
        </div>

    <?php endif; ?>
    <script>
        setTimeout(function () {
            const alertBox = document.querySelector('.alert , .alert-delete , .alert-success');
            if (alertBox) {
                alertBox.style.transition = "opacity 0.5s ease";
                alertBox.style.opacity = "0";
                setTimeout(() => alertBox.remove(), 500);
            }
        }, 3000);
    </script>

    </script>
</body>

</html>