-- Se ejecuta SOLO la primera vez que arranca la BD (volumen vacío).
CREATE DATABASE IF NOT EXISTS comarca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE comarca;

CREATE TABLE IF NOT EXISTS personajes (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  nombre        VARCHAR(60)  NOT NULL,
  raza          ENUM('Hobbit','Humano','Elfo','Enano','Mago') NOT NULL,
  hogar         VARCHAR(80)  NOT NULL,
  arma          VARCHAR(60)  DEFAULT NULL,
  porta_anillo  TINYINT(1)   NOT NULL DEFAULT 0,
  creado        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO personajes (nombre, raza, hogar, arma, porta_anillo) VALUES
  ('Frodo Bolsón',   'Hobbit', 'Bolsón Cerrado, Hobbiton', 'Dardo',            1),
  ('Samsagaz Gamyi', 'Hobbit', 'Hobbiton',                 'Sartén de hierro', 0),
  ('Gandalf',        'Mago',   'Sin hogar fijo',           'Glamdring',        0),
  ('Aragorn',        'Humano', 'Gondor',                   'Andúril',          0),
  ('Legolas',        'Elfo',   'Bosque Negro',             'Arco de Galadhrim',0),
  ('Gimli',          'Enano',  'Montañas Azules',          'Hacha',            0);
