-- Add optional before/after images to projects. When BOTH are filled, the
-- public project detail page renders an interactive draggable slider.
ALTER TABLE `projects`
    ADD COLUMN `before_image` VARCHAR(255) NULL DEFAULT NULL AFTER `cover_thumb`,
    ADD COLUMN `after_image`  VARCHAR(255) NULL DEFAULT NULL AFTER `before_image`;
