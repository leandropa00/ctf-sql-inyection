<?php
// db.php - Conexión y configuración de la base de datos SQLite

$db_file = __DIR__ . '/database.sqlite';

try {
    $pdo = new PDO("sqlite:$db_file");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Crear tabla de usuarios si no existe
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL,
        role TEXT DEFAULT 'user'
    )");

    // Insertar un usuario de prueba (solo si la tabla está vacía)
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    if ($stmt->fetchColumn() == 0) {
        // El flag está en el password de un usuario admin o en un campo específico
        $pdo->exec("INSERT INTO users (username, password, role) VALUES ('admin', 'CTF{SQL_Injection_Is_Fun_2026}', 'admin')");
        $pdo->exec("INSERT INTO users (username, password, role) VALUES ('user1', 'password123', 'user')");
        $pdo->exec("INSERT INTO users (username, password, role) VALUES ('user2', 'secret456', 'user')");
        $pdo->exec("INSERT INTO users (username, password, role) VALUES ('guest', 'guest', 'guest')");
        $pdo->exec("INSERT INTO users (username, password, role) VALUES ('dev', 'dev_pass_2026', 'developer')");
    }

} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
