<?php
// Conexión a MariaDB con PDO. Los datos vienen de las variables de entorno
// del contenedor (DB_HOST, DB_NAME, DB_USER, DB_PASS), definidas en el compose.
function conectar(): PDO {
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4',
                   getenv('DB_HOST'), getenv('DB_NAME'));
    return new PDO($dsn, getenv('DB_USER'), getenv('DB_PASS'), [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}

// Escapa texto antes de mostrarlo en HTML (evita XSS)
function e(?string $t): string {
    return htmlspecialchars($t ?? '', ENT_QUOTES, 'UTF-8');
}

const RAZAS = ['Hobbit', 'Humano', 'Elfo', 'Enano', 'Mago'];

function cabecera(string $titulo): void { ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?> · La Comarca</title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>
<header>
  <h1>🍃 La Comarca</h1>
  <p>Registro de la Compañía del Anillo · Debian + Apache + PHP + MariaDB</p>
</header>
<main>
<?php }

function pie(): void { ?>
</main>
<footer>Stack <strong>comarca</strong> desplegado con Portainer · P14 S&amp;S</footer>
</body>
</html>
<?php }
