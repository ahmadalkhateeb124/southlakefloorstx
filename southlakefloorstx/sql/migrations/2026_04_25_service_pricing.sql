-- Add price + brand fields to services. All optional — service-detail.php
-- falls back to smart category-based auto-detection when these are blank.
ALTER TABLE `services`
    ADD COLUMN `price_low`        VARCHAR(20)  NULL DEFAULT NULL AFTER `accordion`,
    ADD COLUMN `price_high`       VARCHAR(20)  NULL DEFAULT NULL AFTER `price_low`,
    ADD COLUMN `price_unit`       VARCHAR(40)  NOT NULL DEFAULT 'per sq ft' AFTER `price_high`,
    ADD COLUMN `price_note`       VARCHAR(500) NULL DEFAULT NULL AFTER `price_unit`,
    ADD COLUMN `materials_brands` VARCHAR(500) NULL DEFAULT NULL AFTER `price_note`;
