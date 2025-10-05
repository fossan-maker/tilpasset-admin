<?php

declare(strict_types=1);

namespace CAD;

if (!defined('ABSPATH')) {
	exit;
}

final class FrontendTweaks {
	public function register(): void {
		add_action('init', [$this, 'maybe_hide_admin_bar']);
		add_action('wp_head', [$this, 'maybe_remove_adminbar_bump']);
		add_action('template_redirect', [$this, 'maybe_hide_header_footer']);
	}

	private function is_iframe_context(): bool {
		return isset($_GET['cad_noadminbar']) && (string)$_GET['cad_noadminbar'] === '1';
	}

	public function maybe_hide_admin_bar(): void {
		if ($this->is_iframe_context()) {
			add_filter('show_admin_bar', static function ($show) {
				return false;
			}, 1000);
		}
	}

	public function maybe_remove_adminbar_bump(): void {
		if ($this->is_iframe_context()) {
			echo "\n<style id=\"cad-no-adminbar\">html{margin-top:0 !important;} @media screen and (max-width:782px){html{margin-top:0 !important;}}</style>\n";
		}
	}

	public function maybe_hide_header_footer(): void {
		if (!$this->is_iframe_context()) {
			return;
		}
		
		$options = get_option(Settings::OPTION_KEY, []);
		$hide_header = !empty($options['hide_header']);
		$hide_footer = !empty($options['hide_footer']);
		
		if ($hide_header || $hide_footer) {
			add_action('wp_head', [$this, 'add_hide_styles'], 1);
		}
	}

	public function add_hide_styles(): void {
		$options = get_option(Settings::OPTION_KEY, []);
		$hide_header = !empty($options['hide_header']);
		$hide_footer = !empty($options['hide_footer']);
		
		echo '<style id="cad-hide-header-footer">';
		if ($hide_header) {
			echo 'header, .site-header, #masthead, .header, [role="banner"] { display: none !important; }';
		}
		if ($hide_footer) {
			echo 'footer, .site-footer, #colophon, .footer, [role="contentinfo"] { display: none !important; }';
		}
		echo '</style>';
	}
}



