# CTF SQL Injection (Login)

Este es un entorno de práctica simple para entender y explotar una vulnerabilidad de SQL Injection en un formulario de login.

## Estructura del Proyecto

- `index.php`: Página de inicio con enlaces a ambas rutas.
- `db.php`: Configuración de la base de datos SQLite y creación de la tabla de usuarios.
- `login_vulnerable.php`: Implementación vulnerable a SQLi.
- `login_seguro.php`: Implementación segura usando Sentencias Preparadas.
- `database.sqlite`: Base de datos (se crea automáticamente al acceder a cualquier página).

## Cómo ejecutar

### Localmente (con PHP instalado)

```bash
php -S localhost:8000
```

### Con Docker (Recomendado)

```bash
docker-compose up -d --build
```

Esto expondrá la aplicación en `http://0.0.0.0:8000` (accesible desde cualquier interfaz de red).

Luego abre `http://localhost:8000` en tu navegador.

## Objetivo

El objetivo es entrar como el usuario `admin` sin conocer su contraseña. Al lograrlo, se mostrará la FLAG (que en este caso está almacenada en el campo de la contraseña del admin).

## Explotación (Ruta Vulnerable)

En el archivo `login_vulnerable.php`, la consulta SQL se construye así:

```sql
SELECT * FROM users WHERE username = '$username' AND password = '$password'
```

### Payload 1: Bypass de Login Básico

Puedes usar el siguiente payload en el campo de **Usuario**:

**Usuario:** `admin' --`
**Contraseña:** (cualquier cosa)

Esto transforma la consulta en:
`SELECT * FROM users WHERE username = 'admin' --' AND password = '...'`
El `--` comenta el resto de la consulta, ignorando la validación de la contraseña.

### Payload 2: Bypass con Tautología

**Usuario:** `admin' OR '1'='1`
**Contraseña:** (cualquier cosa)

Esto hace que la condición `WHERE` siempre sea verdadera para el usuario admin o el primer usuario de la tabla.

## Prevención (Ruta Segura)

En `login_seguro.php`, se utilizan **Sentencias Preparadas (Prepared Statements)**:

```php
$query = "SELECT * FROM users WHERE username = :username AND password = :password";
$stmt = $pdo->prepare($query);
$stmt->bindParam(':username', $username);
$stmt->bindParam(':password', $password);
$stmt->execute();
```

Esto separa la estructura de la consulta de los datos proporcionados por el usuario, haciendo imposible que el input del usuario altere la lógica de la consulta SQL.
