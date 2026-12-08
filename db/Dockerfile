# MariaDB con la tabla de la Compañía ya preparada.
# El init.sql va DENTRO de la imagen, así no hace falta ningún
# bind mount relativo (Portainer no los resuelve en tu carpeta).
FROM mariadb:11.4
COPY init.sql /docker-entrypoint-initdb.d/01-init.sql
