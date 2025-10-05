<?php

declare(strict_types=1);

namespace CAD;

if (!defined('ABSPATH')) {
	exit;
}

final class Plugin {
	private static ?Plugin $instance = null;

	public static function instance(): Plugin {
		if (self::$instance === null) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action('plugins_loaded', [$this, 'init']);
	}

	public function init(): void {
		(new Settings())->register();
		(new DashboardScreen())->register();
		(new DashboardRedirect())->register();
		(new AdminBar())->register();
		(new FrontendTweaks())->register();
	}
}

// Bootstrap
Plugin::instance();


