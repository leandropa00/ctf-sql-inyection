<?php
// login_vulnerable.php - Ruta con vulnerabilidad SQL Injection (Bypass y UNION)

require_once 'db.php';

$message = "";
$all_users = [];
$user_data = null;
$error_sql = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // VULNERABILIDAD: Concatenación directa de variables en la consulta SQL
    // Seleccionamos campos específicos para facilitar la práctica de UNION
    $query = "SELECT id, username, role FROM users WHERE username = '$username' AND password = '$password'";
    
    try {
        // Usamos query() directamente para permitir la inyección
        $stmt = $pdo->query($query);
        $all_users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $user_data = $all_users[0] ?? null;

        if ($user_data) {
            $message = "¡Login exitoso! Bienvenido, " . htmlspecialchars($user_data['username']);
        } else {
            $message = "Usuario o contraseña incorrectos.";
        }
    } catch (PDOException $e) {
        $error_sql = $e->getMessage();
        $message = "Error en la consulta SQL.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Vulnerable - CTF SQLi</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #f0f0f0; margin: 0; padding: 20px; }
        .login-box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 100%; max-width: 600px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #d9534f; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .message { margin-top: 15px; padding: 10px; border-radius: 4px; }
        .success { background-color: #dff0d8; color: #3c763d; }
        .error { background-color: #f2dede; color: #a94442; }
        .debug { background-color: #eee; font-family: monospace; font-size: 0.8em; padding: 10px; margin-top: 10px; border-left: 4px solid #ccc; overflow-x: auto; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 0.9em; }
        .data-table th, .data-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .data-table th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login Vulnerable (Bypass & UNION)</h2>
        <p>Intenta entrar como admin o extraer datos usando <code>UNION SELECT</code>.</p>
        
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

        <?php if ($error_sql): ?>
            <div class="debug" style="color: #a94442;">
                <strong>Error SQL:</strong> <?php echo htmlspecialchars($error_sql); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($query)): ?>
            <div class="debug">
                <strong>Query ejecutada:</strong><br>
                <code><?php echo htmlspecialchars($query); ?></code>
            </div>
        <?php endif; ?>

        <?php if (!empty($all_users)): ?>
            <div class="message success">
                <strong>Datos retornados por la consulta:</strong>
                <table class="data-table">
                    <tr>
                        <?php foreach (array_keys($all_users[0]) as $key): ?>
                            <th><?php echo htmlspecialchars($key); ?></th>
                        <?php endforeach; ?>
                    </tr>
                    <?php foreach ($all_users as $row): ?>
                        <tr>
                            <?php foreach ($row as $value): ?>
                                <td><?php echo htmlspecialchars($value); ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
            
            <?php 
            // Mostrar la FLAG si el usuario admin está en los resultados (ya sea por bypass o por UNION)
            $isAdminPresent = false;
            foreach ($all_users as $row) {
                if (isset($row['username']) && $row['username'] === 'admin') {
                    $isAdminPresent = true;
                    break;
                }
            }
            if ($isAdminPresent): 
                // Buscamos la contraseña real del admin en la DB para mostrar la FLAG
                $stmt_flag = $pdo->prepare("SELECT password FROM users WHERE username = 'admin'");
                $stmt_flag->execute();
                $flag = $stmt_flag->fetchColumn();
            ?>
                <div class="message success" style="border: 2px solid #3c763d;">
                    <strong>🚩 FLAG ENCONTRADA:</strong> <code><?php echo htmlspecialchars($flag); ?></code>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <p><a href="index.php">Volver al inicio</a></p>
    </div>
</body>
</html>
