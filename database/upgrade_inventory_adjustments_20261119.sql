-- =============================================================
-- Ajustes de inventario
-- Agrega descripcion y precio unitario historico a los movimientos.
--
-- Ejecutar sobre la base de datos de la aplicacion, por ejemplo:
--   mysql -u root sgmensajeria_web < database/upgrade_inventory_adjustments_20261119.sql
-- =============================================================

ALTER TABLE `inventory_movements`
  ADD COLUMN IF NOT EXISTS `notes` TEXT NULL AFTER `reason`,
  ADD COLUMN IF NOT EXISTS `unit_price` DECIMAL(15,2) NULL AFTER `notes`;
