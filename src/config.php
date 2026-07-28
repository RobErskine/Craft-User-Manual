<?php

/**
 * usermanual plugin for Craft CMS 4.x / 5.x
 *
 * Craft User Manual allows developers (or even content editors) to provide CMS
 * documentation using Craft's built-in sections (singles, channels, or structures)
 * to create a `User Manual` or `Help` section directly in the control panel.
 *
 * @link      https://twitter.com/erskinerob
 * @copyright Copyright (c) 2018 Rob Erskine
 */

/**
 * usermanual config.php
 *
 * This file exists only as a template for the usermanual settings.
 * It does nothing on its own.
 *
 * Don't edit this file, instead copy it to 'craft/config' as 'usermanual.php'
 * and make your changes there to override default settings.
 *
 * Once copied to 'craft/config', this file will be multi-environment aware as
 * well, so you can have different settings groups for each environment, just as
 * you do for 'general.php'
 */

return [
    'pluginNameOverride' => null,
    'templateOverride' => null,
    'section' => null, // section ID (int) or section handle (string)
    'enabledSideBar' => true,

    // --- Markdown sync (since 5.1.0) ---------------------------------------
    // Folder of `.md` files imported into the section by `craft usermanual/sync`.
    // Alias-aware (e.g. '@root/help-manual'). Null disables the sync.
    'managedFolder' => null,
    // Make markdown-backed pages read-only in the CP (markdown = source of truth).
    'readOnlyManaged' => false,
    // Field handle that stores the markdown body on the section's entries.
    // Defaults to 'body'; set to your field handle if you use a templateOverride.
    'bodyField' => 'body',
    // Also reorder EXISTING pages on each sync to match their front-matter
    // `order` (structure sections only). Off by default, so ordering done by
    // hand in the CP is preserved.
    'enforceOrder' => false,
];
