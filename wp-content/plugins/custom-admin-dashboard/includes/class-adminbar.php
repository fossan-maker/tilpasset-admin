<?php

declare(strict_types=1);

namespace CAD;

if (!defined('ABSPATH')) {
	exit;
}

final class AdminBar {
	public function register(): void {
		add_action('admin_bar_menu', [$this, 'add_links'], 100);
	}

	public function add_links(\WP_Admin_Bar $wp_admin_bar): void {
		if (!is_user_logged_in()) {
			return;
		}
		$options = get_option(Settings::OPTION_KEY, []);
		$menu_title = isset($options['adminbar_menu_title']) && $options['adminbar_menu_title'] !== '' ? $options['adminbar_menu_title'] : __('Snarveier', 'custom-admin-dashboard');
		$links = isset($options['links']) && is_array($options['links']) ? $options['links'] : [];

		$wp_admin_bar->add_node([
			'id' => 'cad-shortcuts',
			'title' => esc_html($menu_title),
			'href' => false,
		]);

		foreach ($links as $index => $link) {
			$name = isset($link['name']) ? (string)$link['name'] : '';
			$url = isset($link['url']) ? (string)$link['url'] : '';
			$new_tab = !empty($link['new_tab']);
			if ($name === '' || $url === '') {
				continue;
			}
			$wp_admin_bar->add_node([
				'parent' => 'cad-shortcuts',
				'id' => 'cad-shortcut-' . (string)$index,
				'title' => esc_html($name),
				'href' => esc_url($url),
				'meta' => $new_tab ? [ 'target' => '_blank', 'rel' => 'noopener' ] : [],
			]);
		}
	}
}



