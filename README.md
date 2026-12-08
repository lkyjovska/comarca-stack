# 🍃 Stack «La Comarca» — P14 Portainer

Stack multicontenedor desplegado con **Portainer** (método *Repository*) en el VPS sauron.

| Servicio | Qué es | Puerto interno |
|---|---|---|
| `comarca-web` | Debian + Apache + PHP: CRUD de la Compañía del Anillo | 80 |
| `comarca-db` | MariaDB 11.4 con la tabla `personajes` (init.sql) | 3306 (solo red interna) |
| `comarca-pma` | phpMyAdmin | 80 |
| `comarca-ojo` | Flask (Python): «El Ojo de Sauron» | 5000 |
| `comarca-redis` | Redis: contador de miradas del Ojo | 6379 (solo red interna) |

No se publica ningún puerto en el host: se accede por **Nginx Proxy Manager** (red `proxy`).
La base de datos y Redis solo están en la red privada `comarca-interna`.

## Variables (Portainer → Environment variables)

| Variable | Uso |
|---|---|
| `MARIADB_ROOT_PASSWORD` | contraseña de root de MariaDB |
| `MARIADB_PASSWORD` | contraseña del usuario `hobbit` (la usan la web y el Ojo) |
| `PMA_URL` | (opcional) URL pública de phpMyAdmin |

Las contraseñas **no** están en el repositorio: se escriben en Portainer al desplegar.

## Estructura

```
compose.yaml
db/   Dockerfile, init.sql
web/  Dockerfile, src/ (index, crear, editar, borrar, formulario, db.php, estilo.css)
ojo/  Dockerfile, app.py, requirements.txt, templates/ojo.html
```

Los ficheros van **dentro de las imágenes** (`COPY` en los Dockerfile) en lugar de en bind mounts
relativos, porque Portainer resuelve las rutas relativas dentro de su propio contenedor.
