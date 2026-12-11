CREATE DATABASE IF NOT EXISTS CasoEstudioMN;
USE CasoEstudioMN;

-- 1. Creación de la tabla
CREATE TABLE CasasSistema (
    IdCasa BIGINT NOT NULL AUTO_INCREMENT,
    DescripcionCasa VARCHAR(30) NOT NULL,
    PrecioCasa DECIMAL(10,2) NOT NULL,
    UsuarioAlquiler VARCHAR(30) NULL,
    FechaAlquiler DATETIME NULL,
    PRIMARY KEY (IdCasa)
);

-- 2. Inserción de los 5 registros iniciales obligatorios
INSERT INTO CasasSistema (DescripcionCasa, PrecioCasa, UsuarioAlquiler, FechaAlquiler)
VALUES ('Casa en San José', 190000, null, null);

INSERT INTO CasasSistema (DescripcionCasa, PrecioCasa, UsuarioAlquiler, FechaAlquiler)
VALUES ('Casa en Alajuela', 145000, null, null);

INSERT INTO CasasSistema (DescripcionCasa, PrecioCasa, UsuarioAlquiler, FechaAlquiler)
VALUES ('Casa en Cartago', 115000, null, null);

INSERT INTO CasasSistema (DescripcionCasa, PrecioCasa, UsuarioAlquiler, FechaAlquiler)
VALUES ('Casa en Heredia', 122000, null, null);

INSERT INTO CasasSistema (DescripcionCasa, PrecioCasa, UsuarioAlquiler, FechaAlquiler)
VALUES ('Casa en Guanacaste', 105000, null, null);

-- 3. Procedimientos Almacenados Obligatorios
DELIMITER //

-- SP 1: Consulta de casas (filtra entre 115.000 y 180.000, ordena disponibles primero y formatea fecha)
CREATE PROCEDURE sp_ConsultarCasas()
BEGIN
    SELECT 
        IdCasa,
        DescripcionCasa,
        PrecioCasa,
        IFNULL(UsuarioAlquiler, 'N/A') AS UsuarioAlquiler,
        CASE 
            WHEN UsuarioAlquiler IS NULL THEN 'Disponible'
            ELSE 'Reservada'
        END AS Estado,
        IFNULL(DATE_FORMAT(FechaAlquiler, '%d/%m/%Y'), '') AS FechaAlquilerFormateada
    FROM CasasSistema
    WHERE PrecioCasa BETWEEN 115000 AND 180000
    ORDER BY (UsuarioAlquiler IS NULL) DESC, IdCasa ASC;
END //

-- SP 2: Obtener casas disponibles (para llenar el DropdownList y obtener su precio)
CREATE PROCEDURE sp_ObtenerCasasDisponibles()
BEGIN
    SELECT 
        IdCasa,
        DescripcionCasa,
        PrecioCasa
    FROM CasasSistema
    WHERE UsuarioAlquiler IS NULL
    ORDER BY IdCasa ASC;
END //

-- SP 3: Registrar alquiler (actualiza usuario y fecha actual del sistema)
CREATE PROCEDURE sp_AlquilarCasa(
    IN p_IdCasa BIGINT,
    IN p_UsuarioAlquiler VARCHAR(30)
)
BEGIN
    UPDATE CasasSistema
    SET 
        UsuarioAlquiler = p_UsuarioAlquiler,
        FechaAlquiler = NOW()
    WHERE IdCasa = p_IdCasa 
      AND UsuarioAlquiler IS NULL;
END //

DELIMITER ;