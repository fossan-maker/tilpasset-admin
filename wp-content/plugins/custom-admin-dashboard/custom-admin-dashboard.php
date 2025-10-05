<?php
/**
 * Plugin Name: Custom Admin Dashboard & Admin Bar Links
 * Description: Erstatt kontrollpanelet med en valgt side, og legg til egne snarveier i admin-linjen.
 * Version: 1.0.0
 * Author: Bent Fossan
 * License: GPLv2 or later
 * Text Domain: custom-admin-dashboard
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

require_once __DIR__ . '/includes/class-plugin.php';
require_once __DIR__ . '/includes/class-settings.php';
require_once __DIR__ . '/includes/class-dashboard-redirect.php';
require_once __DIR__ . '/includes/class-adminbar.php';
require_once __DIR__ . '/includes/class-dashboard-screen.php';
require_once __DIR__ . '/includes/class-frontend-tweaks.php';


