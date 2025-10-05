<?php

declare(strict_types=1);

namespace CAD;

if (!defined('ABSPATH')) {
	exit;
}

final class DashboardRedirect {
	public function register(): void {
		add_action('load-index.php', [$this, 'maybe_redirect_dashboard']);
	}

	public function maybe_redirect_dashboard(): void {
		if (!is_admin() || !current_user_can('read')) {
			return;
		}
		$options = get_option(Settings::OPTION_KEY, []);
		$dashboard_page_id = isset($options['dashboard_page_id']) ? absint($options['dashboard_page_id']) : 0;
		if ($dashboard_page_id <= 0) {
			return;
		}
		$target = add_query_arg(['page' => 'cad-dashboard'], admin_url('index.php'));
		if (!$target) {
			return;
		}
		wp_safe_redirect($target);
		exit;
	}
}


