<?php
session_start();
include 'db.php';
if (!isset($_SESSION['login'])) die("Acceso denegado. <a href='index.php'>Login</a>");

// --- LOGICA DEL CRUD ---
// CREATE
if (isset($_POST['add'])) {
    $n = $_POST['nombre']; $a = $_POST['apellido'];
    $conn->query("INSERT INTO actor (first_name, last_name) VALUES ('$n', '$a')");
}
// DELETE
if (isset($_GET['del'])) {
    $id = $_GET['del'];
    $conn->query("DELETE FROM actor WHERE actor_id=$id");
}
// READ
$actores = $conn->query("SELECT * FROM actor ORDER BY last_update DESC LIMIT 10");
?>

<h2>Gestión de Actores (Sakila)</h2>
<form method="post">
    Nombre: <input type="text" name="nombre" required>
    Apellido: <input type="text" name="apellido" required>
    <button type="submit" name="add">Agregar Actor</button>
</form>

<table border="1">
    <tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>Acción</th></tr>
    <?php while($row = $actores->fetch_assoc()): ?>
    <tr>
        <td><?= $row['actor_id'] ?></td>
        <td><?= $row['first_name'] ?></td>
        <td><?= $row['last_name'] ?></td>
        <td><a href="?del=<?= $row['actor_id'] ?>">Eliminar</a></td>
    </tr>
    <?php endwhile; ?>
</table>