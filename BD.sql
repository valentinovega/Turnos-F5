-- Deja el precio únicamente en turnos y fija la tarifa vigente en $30.000.
-- Puede ejecutarse en bases que tengan reserva_precio o precio en reservas.

-- Agrega precio a turnos solamente cuando todavía no existe esa columna.
SET @columna_precio_turno = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'turnos' AND COLUMN_NAME = 'precio'
);
SET @sql_precio_turno = IF(
    @columna_precio_turno = 0,
    'ALTER TABLE turnos ADD COLUMN precio DECIMAL(10,2) NOT NULL DEFAULT 30000.00',
    'SELECT 1'
);
PREPARE sentencia_precio_turno FROM @sql_precio_turno;
EXECUTE sentencia_precio_turno;
DEALLOCATE PREPARE sentencia_precio_turno;

-- Normaliza la tarifa de todos los turnos al valor acordado.
UPDATE turnos SET precio = 30000.00;

-- Detecta el nombre usado en la versión anterior y elimina ese dato duplicado.
SET @columna_precio_reserva = (
    SELECT COLUMN_NAME FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'reservas'
      AND COLUMN_NAME IN ('reserva_precio', 'precio')
    LIMIT 1
);
SET @sql_precio_reserva = IF(
    @columna_precio_reserva IS NULL,
    'SELECT 1',
    CONCAT('ALTER TABLE reservas DROP COLUMN `', @columna_precio_reserva, '`')
);
PREPARE sentencia_precio_reserva FROM @sql_precio_reserva;
EXECUTE sentencia_precio_reserva;
DEALLOCATE PREPARE sentencia_precio_reserva;
