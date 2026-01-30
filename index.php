<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $u = $_POST['user']; $p = $_POST['pass'];
    // Nota: En producción usa password_hash/verify. Aquí es texto plano por simplicidad.
    $sql = "SELECT * FROM staff WHERE username='$u' AND password='$p'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $_SESSION['login'] = true;
        header("Location: crud.php"); // Redirigir al CRUD
    } else {
        echo "Credenciales incorrectas.";
    }
}
?>
<form method="post">
    Usuario (Mike): <input type="text" name="user" required>
    Pass (1234): <input type="password" name="pass" required>
    <button type="submit">Entrar</button>
</form>