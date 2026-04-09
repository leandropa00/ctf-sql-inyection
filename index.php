<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CTF SQL Injection - Inicio</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f0f0f0; margin: 0; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.1); text-align: center; max-width: 500px; }
        h1 { color: #333; }
        .links { display: flex; flex-direction: column; gap: 15px; margin-top: 20px; }
        .link-button { padding: 15px; text-decoration: none; color: white; border-radius: 5px; font-weight: bold; transition: opacity 0.3s; }
        .vulnerable { background-color: #d9534f; }
        .secure { background-color: #5cb85c; }
        .link-button:hover { opacity: 0.8; }
        .info { margin-top: 20px; font-size: 0.9em; color: #666; text-align: left; }
    </style>
</head>
<body>
    <div class="container">
        <h1>CTF: SQL Injection</h1>
        <p>Selecciona una ruta para practicar o ver la diferencia.</p>
        
        <div class="links">
            <a href="login_vulnerable.php" class="link-button vulnerable">Ruta Vulnerable (Bypass & UNION)</a>
            <a href="login_seguro.php" class="link-button secure">Ruta Segura (Prepared Statements)</a>
        </div>

        <div class="info">
            <h3>Objetivos:</h3>
            <ul>
                <li><strong>Bypass:</strong> Accede como <code>admin</code> sin contraseña.</li>
                <li><strong>UNION:</strong> Extrae todas las contraseñas de la tabla <code>users</code>.</li>
            </ul>
            <p><strong>Pista:</strong> El login vulnerable usa concatenación directa de strings.</p>
        </div>
    </div>
</body>
</html>
