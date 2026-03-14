-- Ejecutar este SQL en phpMyAdmin para arreglar permisos
-- Copia y pega esto en la pestaña SQL de phpMyAdmin

GRANT ALL PRIVILEGES ON bibliot3_biblioteca_nueva.* TO 'bibliot3_biblioteca_nueva'@'localhost';
FLUSH PRIVILEGES;

-- Verificar permisos
SHOW GRANTS FOR 'bibliot3_biblioteca_nueva'@'localhost';
