<?php

declare(strict_types=1);

namespace CAD;

if (!defined('ABSPATH')) {
	exit;
}

final class Settings {
	public const OPTION_KEY = 'cad_settings';

	public function register(): void {
		add_action('admin_menu', [$this, 'add_tools_page']);
		add_action('admin_init', [$this, 'register_settings']);
	}

	public function add_tools_page(): void {
		add_management_page(
			__('Custom Admin', 'custom-admin-dashboard'),
			__('Custom Admin', 'custom-admin-dashboard'),
			'manage_options',
			'cad-settings',
			[$this, 'render_page']
		);
	}

	public function register_settings(): void {
		register_setting(self::OPTION_KEY, self::OPTION_KEY, [
			'sanitize_callback' => [$this, 'sanitize_settings'],
			'default' => [
				'dashboard_page_id' => 0,
				'adminbar_menu_title' => 'Snarveier',
				'links' => [],
				'hide_header' => 0,
				'hide_footer' => 0,
			],
		]);
	}

	/** @param array<string,mixed> $input */
	public function sanitize_settings($input): array {
		$output = [
			'dashboard_page_id' => 0,
			'adminbar_menu_title' => 'Snarveier',
			'links' => [],
			'hide_header' => 0,
			'hide_footer' => 0,
		];

		$output['dashboard_page_id'] = isset($input['dashboard_page_id']) ? absint($input['dashboard_page_id']) : 0;
		$output['adminbar_menu_title'] = isset($input['adminbar_menu_title']) ? sanitize_text_field((string)$input['adminbar_menu_title']) : 'Snarveier';
		$output['hide_header'] = !empty($input['hide_header']) ? 1 : 0;
		$output['hide_footer'] = !empty($input['hide_footer']) ? 1 : 0;

		$links = isset($input['links']) && is_array($input['links']) ? $input['links'] : [];
		$sanitized_links = [];
		foreach ($links as $link) {
			$name = isset($link['name']) ? sanitize_text_field((string)$link['name']) : '';
			$url = isset($link['url']) ? esc_url_raw((string)$link['url']) : '';
			$new_tab = !empty($link['new_tab']) ? 1 : 0;
			if ($name !== '' && $url !== '') {
				$sanitized_links[] = [
					'name' => $name,
					'url' => $url,
					'new_tab' => $new_tab,
				];
			}
		}
		$output['links'] = $sanitized_links;

		return $output;
	}

	public function render_page(): void {
		$options = get_option(self::OPTION_KEY, []);
		$dashboard_page_id = isset($options['dashboard_page_id']) ? absint($options['dashboard_page_id']) : 0;
		$adminbar_menu_title = isset($options['adminbar_menu_title']) ? sanitize_text_field((string)$options['adminbar_menu_title']) : 'Snarveier';
		$links = isset($options['links']) && is_array($options['links']) ? $options['links'] : [];
		$hide_header = !empty($options['hide_header']);
		$hide_footer = !empty($options['hide_footer']);
		?>
		<div class="wrap">
			<h1><?php echo esc_html__('Custom Admin', 'custom-admin-dashboard'); ?></h1>
			<form method="post" action="options.php">
				<?php settings_fields(self::OPTION_KEY); ?>
				<h2 class="title"><?php esc_html_e('Erstatt kontrollpanelet', 'custom-admin-dashboard'); ?></h2>
				<p><?php esc_html_e('Velg en side som vises i stedet for standard kontrollpanel. Siden gjengis normalt i frontend slik at Gutenberg/Elementor/Bricks fungerer.', 'custom-admin-dashboard'); ?></p>
				<?php
				wp_dropdown_pages([
					'name' => self::OPTION_KEY . '[dashboard_page_id]',
					'show_option_none' => __('— Ingen —', 'custom-admin-dashboard'),
					'option_none_value' => '0',
					'selected' => $dashboard_page_id,
				]);
				?>
				
				<table class="form-table" role="presentation" style="margin-top:1rem;">
					<tr>
						<th scope="row"><?php esc_html_e('Visning', 'custom-admin-dashboard'); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr(self::OPTION_KEY); ?>[hide_header]" value="1" <?php checked($hide_header); ?> />
								<?php esc_html_e('Skjul header på dashboard-siden', 'custom-admin-dashboard'); ?>
							</label><br>
							<label>
								<input type="checkbox" name="<?php echo esc_attr(self::OPTION_KEY); ?>[hide_footer]" value="1" <?php checked($hide_footer); ?> />
								<?php esc_html_e('Skjul footer på dashboard-siden', 'custom-admin-dashboard'); ?>
							</label>
						</td>
					</tr>
				</table>
				<h2 class="title" style="margin-top:2rem;"><?php esc_html_e('Admin-linje snarveier', 'custom-admin-dashboard'); ?></h2>
				<p><?php esc_html_e('Angi meny-tittel og ubegrensede lenker (Navn, URL, Ny fane).', 'custom-admin-dashboard'); ?></p>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="cad_adminbar_menu_title"><?php esc_html_e('Meny-tittel', 'custom-admin-dashboard'); ?></label></th>
						<td>
							<input type="text" id="cad_adminbar_menu_title" name="<?php echo esc_attr(self::OPTION_KEY); ?>[adminbar_menu_title]" value="<?php echo esc_attr($adminbar_menu_title); ?>" class="regular-text" />
						</td>
					</tr>
				</table>

				<div id="cad-links" class="cad-sortable-links">
					<?php foreach ($links as $idx => $link) : ?>
						<div class="cad-link-item" data-index="<?php echo (int)$idx; ?>" style="display:flex;gap:8px;align-items:center;margin-bottom:8px;padding:8px;border:1px solid #ddd;border-radius:4px;background:#fff;cursor:move;">
							<span class="dashicons dashicons-menu" style="color:#666;cursor:move;"></span>
							<input type="text" placeholder="<?php esc_attr_e('Navn', 'custom-admin-dashboard'); ?>" name="<?php echo esc_attr(self::OPTION_KEY); ?>[links][<?php echo (int)$idx; ?>][name]" value="<?php echo esc_attr((string)$link['name']); ?>" />
							<input style="width:40%;" type="text" placeholder="<?php esc_attr_e('URL', 'custom-admin-dashboard'); ?>" name="<?php echo esc_attr(self::OPTION_KEY); ?>[links][<?php echo (int)$idx; ?>][url]" value="<?php echo esc_attr((string)$link['url']); ?>" />
							<label><input type="checkbox" name="<?php echo esc_attr(self::OPTION_KEY); ?>[links][<?php echo (int)$idx; ?>][new_tab]" value="1" <?php checked(!empty($link['new_tab'])); ?> /> <?php esc_html_e('Ny fane', 'custom-admin-dashboard'); ?></label>
							<button type="button" class="button button-small cad-remove-link" style="color:#a00;"><?php esc_html_e('Fjern', 'custom-admin-dashboard'); ?></button>
						</div>
					<?php endforeach; ?>
				</div>
				<p>
					<button type="button" class="button" id="cad-add-link"><?php esc_html_e('Legg til lenke', 'custom-admin-dashboard'); ?></button>
				</p>

				<?php submit_button(); ?>
			</form>
		</div>
		<script>
		(function(){
			const addBtn = document.getElementById('cad-add-link');
			const container = document.getElementById('cad-links');
			let idx = <?php echo (int)count($links); ?>;
			let draggedElement = null;
			let draggedIndex = -1;
			let dropIndicator = null;
			
			// Ren JavaScript drag & drop implementasjon
			function makeSortable() {
				const items = container.querySelectorAll('.cad-link-item');
				items.forEach((item, index) => {
					item.draggable = true;
					item.addEventListener('dragstart', handleDragStart);
					item.addEventListener('dragover', handleDragOver);
					item.addEventListener('dragenter', handleDragEnter);
					item.addEventListener('dragleave', handleDragLeave);
					item.addEventListener('drop', handleDrop);
					item.addEventListener('dragend', handleDragEnd);
				});
			}
			
			function createDropIndicator() {
				if (!dropIndicator) {
					dropIndicator = document.createElement('div');
					dropIndicator.className = 'cad-drop-indicator';
					dropIndicator.style.cssText = 'height: 3px; background: #0073aa; margin: 2px 0; border-radius: 2px; opacity: 0; transition: opacity 0.2s;';
				}
				return dropIndicator;
			}
			
			function showDropIndicator(targetElement, position) {
				const indicator = createDropIndicator();
				if (position === 'before') {
					targetElement.parentNode.insertBefore(indicator, targetElement);
				} else {
					targetElement.parentNode.insertBefore(indicator, targetElement.nextSibling);
				}
				indicator.style.opacity = '1';
			}
			
			function hideDropIndicator() {
				if (dropIndicator && dropIndicator.parentNode) {
					dropIndicator.parentNode.removeChild(dropIndicator);
				}
			}
			
			function handleDragStart(e) {
				draggedElement = this;
				draggedIndex = Array.from(container.children).indexOf(this);
				this.style.opacity = '0.5';
				this.style.transform = 'rotate(2deg)';
				e.dataTransfer.effectAllowed = 'move';
				e.dataTransfer.setData('text/html', this.outerHTML);
			}
			
			function handleDragOver(e) {
				e.preventDefault();
				e.dataTransfer.dropEffect = 'move';
				
				if (draggedElement && draggedElement !== this) {
					const rect = this.getBoundingClientRect();
					const midpoint = rect.top + (rect.height / 2);
					const position = e.clientY < midpoint ? 'before' : 'after';
					
					hideDropIndicator();
					showDropIndicator(this, position);
				}
				return false;
			}
			
			function handleDragEnter(e) {
				e.preventDefault();
				if (draggedElement && draggedElement !== this) {
					this.style.backgroundColor = '#f0f8ff';
				}
			}
			
			function handleDragLeave(e) {
				if (draggedElement && draggedElement !== this) {
					this.style.backgroundColor = '';
				}
			}
			
			function handleDrop(e) {
				e.preventDefault();
				hideDropIndicator();
				
				if (draggedElement && draggedElement !== this) {
					const dropIndex = Array.from(container.children).indexOf(this);
					const rect = this.getBoundingClientRect();
					const midpoint = rect.top + (rect.height / 2);
					const position = e.clientY < midpoint ? 'before' : 'after';
					
					if (position === 'before') {
						this.parentNode.insertBefore(draggedElement, this);
					} else {
						this.parentNode.insertBefore(draggedElement, this.nextSibling);
					}
					
					updateIndices();
				}
				
				// Reset alle stilarter
				const items = container.querySelectorAll('.cad-link-item');
				items.forEach(item => {
					item.style.backgroundColor = '';
				});
				
				return false;
			}
			
			function handleDragEnd(e) {
				this.style.opacity = '';
				this.style.transform = '';
				this.style.backgroundColor = '';
				hideDropIndicator();
				draggedElement = null;
				draggedIndex = -1;
			}
			
			function updateIndices() {
				const items = container.querySelectorAll('.cad-link-item');
				items.forEach((item, newIndex) => {
					item.setAttribute('data-index', newIndex);
					// Oppdater name-attributter
					const nameInput = item.querySelector('input[placeholder*=\"Navn\"]');
					const urlInput = item.querySelector('input[placeholder*=\"URL\"]');
					const checkbox = item.querySelector('input[type=\"checkbox\"]');
					
					if (nameInput) nameInput.name = '<?php echo esc_js(self::OPTION_KEY); ?>[links][' + newIndex + '][name]';
					if (urlInput) urlInput.name = '<?php echo esc_js(self::OPTION_KEY); ?>[links][' + newIndex + '][url]';
					if (checkbox) checkbox.name = '<?php echo esc_js(self::OPTION_KEY); ?>[links][' + newIndex + '][new_tab]';
				});
			}
			
			// Legg til ny lenke
			addBtn.addEventListener('click', function(){
				const row = document.createElement('div');
				row.className = 'cad-link-item';
				row.setAttribute('data-index', idx);
				row.draggable = true;
				row.style = 'display:flex;gap:8px;align-items:center;margin-bottom:8px;padding:8px;border:1px solid #ddd;border-radius:4px;background:#fff;cursor:move;';
				row.innerHTML = `
					<span class="dashicons dashicons-menu" style="color:#666;cursor:move;">⋮⋮</span>
					<input type="text" placeholder="<?php echo esc_js(__('Navn', 'custom-admin-dashboard')); ?>" name="<?php echo esc_js(self::OPTION_KEY); ?>[links][${idx}][name]" value="" />
					<input style="width:40%;" type="text" placeholder="<?php echo esc_js(__('URL', 'custom-admin-dashboard')); ?>" name="<?php echo esc_js(self::OPTION_KEY); ?>[links][${idx}][url]" value="" />
					<label><input type="checkbox" name="<?php echo esc_js(self::OPTION_KEY); ?>[links][${idx}][new_tab]" value="1" /> <?php echo esc_js(__('Ny fane', 'custom-admin-dashboard')); ?></label>
					<button type="button" class="button button-small cad-remove-link" style="color:#a00;"><?php echo esc_js(__('Fjern', 'custom-admin-dashboard')); ?></button>
				`;
				container.appendChild(row);
				
				// Legg til drag events for ny rad
				row.addEventListener('dragstart', handleDragStart);
				row.addEventListener('dragover', handleDragOver);
				row.addEventListener('dragenter', handleDragEnter);
				row.addEventListener('dragleave', handleDragLeave);
				row.addEventListener('drop', handleDrop);
				row.addEventListener('dragend', handleDragEnd);
				
				idx++;
				updateIndices();
			});
			
			// Fjern lenke
			container.addEventListener('click', function(e) {
				if (e.target.classList.contains('cad-remove-link')) {
					e.target.closest('.cad-link-item').remove();
					updateIndices();
				}
			});
			
			// Initialiser sortable
			document.addEventListener('DOMContentLoaded', makeSortable);
			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', makeSortable);
			} else {
				makeSortable();
			}
		})();
		</script>
		<style>
		.cad-link-item {
			transition: all 0.2s ease;
		}
		.cad-link-item:hover {
			box-shadow: 0 2px 4px rgba(0,0,0,0.1);
		}
		.cad-link-item.dragging {
			opacity: 0.5;
			transform: rotate(2deg);
			box-shadow: 0 4px 12px rgba(0,0,0,0.3);
		}
		.cad-drop-indicator {
			height: 3px;
			background: #0073aa;
			margin: 2px 0;
			border-radius: 2px;
			opacity: 0;
			transition: opacity 0.2s;
		}
		.cad-link-item.drag-over {
			background-color: #f0f8ff !important;
			border-color: #0073aa !important;
		}
		</style>
		<?php
	}
}


