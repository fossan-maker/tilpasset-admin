<?php

declare(strict_types=1);

namespace CAD;

if (!defined('ABSPATH')) {
	exit;
}

final class DashboardScreen {
	public function register(): void {
		add_action('admin_menu', [$this, 'add_dashboard_page']);
	}

	public function add_dashboard_page(): void {
		add_dashboard_page(
			__('Tilpasset kontrollpanel', 'custom-admin-dashboard'),
			__('Tilpasset kontrollpanel', 'custom-admin-dashboard'),
			'read',
			'cad-dashboard',
			[$this, 'render_dashboard_iframe']
		);
	}

	public function render_dashboard_iframe(): void {
		$options = get_option(Settings::OPTION_KEY, []);
		$dashboard_page_id = isset($options['dashboard_page_id']) ? absint($options['dashboard_page_id']) : 0;
		$url = $dashboard_page_id > 0 ? get_permalink($dashboard_page_id) : '';
		if ($url) {
			$url = add_query_arg('cad_noadminbar', '1', $url);
		}
		?>
		<div class="wrap">
			<?php if (!$url) : ?>
				<p><?php esc_html_e('Ingen side valgt. Gå til Verktøy → Custom Admin og velg en side.', 'custom-admin-dashboard'); ?></p>
			<?php else : ?>
				<div id="cad-dashboard-container" style="position:relative;">
					<iframe id="cad-dashboard-iframe" src="<?php echo esc_url($url); ?>" style="width:100%; border:0; min-height:70vh;"></iframe>
				</div>
				<script>
				(function(){
					function resizeIframe(){
						var h = window.innerHeight || document.documentElement.clientHeight;
						var adminbar = document.getElementById('wpadminbar');
						var offset = adminbar ? adminbar.offsetHeight : 32;
						var iframe = document.getElementById('cad-dashboard-iframe');
						if (iframe) { iframe.style.minHeight = (h - offset - 80) + 'px'; }
					}
					window.addEventListener('load', resizeIframe);
					window.addEventListener('resize', resizeIframe);

					function ensureParam(url){
						try {
							var u = new URL(url, window.location.origin);
							if (u.origin !== window.location.origin) return url; // ekstern
							u.searchParams.set('cad_noadminbar', '1');
							return u.toString();
						} catch(e){ return url; }
					}

					function isExternal(url){
						try {
							var u = new URL(url, window.location.origin);
							return u.origin !== window.location.origin;
						} catch(e){ return false; }
					}

					function patchLinks(doc){
						if (!doc) return;
						var anchors = doc.querySelectorAll('a[href]');
						anchors.forEach(function(a){
							var href = a.getAttribute('href');
							if (!href) return;
							
							if (isExternal(href)) {
								// Eksterne lenker: åpne i ny fane
								a.setAttribute('target', '_blank');
								a.setAttribute('rel', 'noopener');
							} else {
								// Interne lenker: legg til parameter for header/footer-valg
								var newHref = ensureParam(href);
								if (newHref !== href) a.setAttribute('href', newHref);
							}
						});
					}

					function bindIframeHandlers(){
						var iframe = document.getElementById('cad-dashboard-iframe');
						if (!iframe) return;
						function tryPatch(){
							try {
								var doc = iframe.contentDocument || iframe.contentWindow.document;
								patchLinks(doc);
								// Intercept klikk for sikkerhets skyld
								doc.addEventListener('click', function(e){
									var t = e.target;
									while (t && t !== doc) {
										if (t.tagName === 'A' && t.getAttribute('href')) {
											var href = t.getAttribute('href');
											
											if (isExternal(href)) {
												// Eksterne lenker: åpne i ny fane
												t.setAttribute('target', '_blank');
												t.setAttribute('rel', 'noopener');
											} else {
												// Interne lenker: legg til parameter for header/footer-valg
												var newHref = ensureParam(href);
												if (newHref !== href) t.setAttribute('href', newHref);
											}
											break;
										}
										t = t.parentNode;
									}
								}, true);
								// Observer dynamisk innhold
								var obs = new MutationObserver(function(){ patchLinks(doc); });
								obs.observe(doc.documentElement, { subtree: true, childList: true, attributes: true, attributeFilter: ['href'] });
							} catch(e) { /* cross-origin el.l. */ }
						}
						iframe.addEventListener('load', tryPatch);
						// init for første last
						tryPatch();
					}

					bindIframeHandlers();
					// Skjul tittel og skjerm-meta-lenker rundt iframe på denne siden
					document.addEventListener('DOMContentLoaded', function(){
						var h1 = document.querySelector('.wrap > h1');
						if (h1) { h1.style.display = 'none'; }
						var meta = document.getElementById('screen-meta-links');
						if (meta) { meta.style.display = 'none'; }
					});
				})();
				</script>
			<?php endif; ?>
		</div>
		<?php
	}
}


