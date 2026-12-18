-- Active: 1789981285895@@127.0.0.1@3306@dwes_tienda_pdo

/*
    Permite la creación de un usuario con privilegios restringidos:
    Base de Datos: dwes_tienda
    Privilegios:
        - INSERT
        - UPDATE
        - DELETE
        - SELECT
        
*/
USE fp;
DROP USER IF EXISTS 'user_dwes_mvc'@'localhost';
CREATE USER IF NOT EXISTS 'user_dwes_mvc'@'localhost' IDENTIFIED BY '123456';
GRANT SELECT, INSERT, UPDATE, DELETE ON fp.* TO 'user_dwes_mvc'@'localhost';
flush privileges;

SELECT * FROM mysql.user;