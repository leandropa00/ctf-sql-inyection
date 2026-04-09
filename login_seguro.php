<?php
// login_seguro.php - Ruta protegida contra SQL Injection

require_once 'db.php';

$message = "";
$user_data = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // SEGURIDAD: Uso de sentencias preparadas (Prepared Statements)
    $query = "SELECT * FROM users WHERE username = :username AND password = :password";
    
    try {
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password);
        $stmt->execute();
        $user_data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user_data) {
            $message = "¡Login exitoso! Bienvenido, " . htmlspecialchars($user_data['username']);
        } else {
            $message = "Usuario o contraseña incorrectos.";
        }
    } catch (PDOException $e) {
        $message = "Error en la consulta SQL: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Seguro - CTF SQLi</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f0f0f0; }
        .login-box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 350px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #5cb85c; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .message { margin-top: 15px; padding: 10px; border-radius: 4px; }
        .success { background-color: #dff0d8; color: #3c763d; }
        .error { background-color: #f2dede; color: #a94442; }
        .debug { background-color: #eee; font-family: monospace; font-size: 0.8em; padding: 5px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login Seguro</h2>
        <p>Esta ruta utiliza sentencias preparadas para evitar SQLi.</p>
        <form method="POST">
            <input type="text" name="username" placeholder="Usuario" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Entrar</button>
        </form>

        <?php if ($message): ?>
            <div class="message <?php echo $user_data ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if (isset($query)): ?>
            <div class="debug">
                <strong>Query preparada:</strong><br>
                <?php echo htmlspecialchars($query); ?>
            </div>
        <?php endif; ?>

        <?php if ($user_data && $user_data['role'] === 'admin'): ?>
            <div class="message success">
                <strong>FLAG:</strong> <?php echo htmlspecialchars($user_data['password']); ?>
            </div>
        <?php endif; ?>
        
        <p><a href="index.php">Volver al inicio</a></p>
    </div>
</body>
</html>
