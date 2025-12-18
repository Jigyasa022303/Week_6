<?php
include 'db.php';
$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (isset($_POST['update'])) {
    $stmt = $conn->prepare(
        "UPDATE students SET name=?, email=?, course=? WHERE id=?"
    );
    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['course'],
        $id
    ]);
    header("Location: index.php");
}
?>

<form method="post">
Name: <input value="<?= $data['name'] ?>" name="name"><br>
Email: <input value="<?= $data['email'] ?>" name="email"><br>
Course: <input value="<?= $data['course'] ?>" name="course"><br>
<button name="update">Update</button>
</form>
