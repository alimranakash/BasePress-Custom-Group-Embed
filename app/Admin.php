<?php
/**
 * All admin facing functions
 */
namespace Worzen\Basepress_Custom_Group_Display\App;
use Codexpert\Plugin\Base;
use Codexpert\Plugin\Metabox;

/**
 * if accessed directly, exit.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @package Plugin
 * @subpackage Admin
 * @author Codexpert <hi@codexpert.io>
 */
class Admin extends Base {

	public $plugin;

	/**
	 * Constructor function
	 */
	public function __construct( $plugin ) {
		$this->plugin	= $plugin;
		$this->slug		= $this->plugin['TextDomain'];
		$this->name		= $this->plugin['Name'];
		$this->server	= $this->plugin['server'];
		$this->version	= $this->plugin['Version'];
	}

	/**
	 * Internationalization
	 */
	public function i18n() {
		load_plugin_textdomain( 'plugin-client', false, BCGD_DIR . '/languages/' );
	}

	/**
	 * Installer. Runs once when the plugin in activated.
	 *
	 * @since 1.0
	 */
	public function install() {

		if( ! get_option( 'plugin-client_version' ) ){
			update_option( 'plugin-client_version', $this->version );
		}
		
		if( ! get_option( 'plugin-client_install_time' ) ){
			update_option( 'plugin-client_install_time', time() );
		}
	}

	/**
	 * Enqueue JavaScripts and stylesheets
	 */
	public function enqueue_scripts($hook) {
		$min = defined( 'BCGD_DEBUG' ) && BCGD_DEBUG ? '' : '.min';
		
		wp_enqueue_style( $this->slug, plugins_url( "/assets/css/admin{$min}.css", BCGD ), '', $this->version, 'all' );

		wp_enqueue_script( $this->slug, plugins_url( "/assets/js/admin{$min}.js", BCGD ), [ 'jquery' ], $this->version, true );

		if ($hook !== 'knowledgebase_page_basepress_sections') return;

	    wp_add_inline_script('jquery-core', '
	        jQuery(document).ready(function () {
	            function injectShortcodeColumn() {
	                const $header = jQuery(".sections-header");
	                if ($header.find(".section-shortcode-th").length === 0) {
	                    $header.append(`<div class="section-shortcode-th">Shortcode</div>`);
	                }

	                jQuery("#sections-table ul li").each(function () {
	                    const $li = jQuery(this);
	                    if ($li.find(".section-shortcode").length > 0) return;

	                    const slug = $li.find(".section-slug").text().trim();
	                    if (!slug) return;

	                    const shortcode = `[bp_group slug=${slug}]`;
	                    const tilesShortcode = `[bp_group_tiles slug=${slug}]`;

	                    const $shortcodeField = jQuery(`
	                        <div class="section-shortcode">
	                            <div class="shortcode-row">
	                                <label>Articles List:</label>
	                                <input type="text" class="bp-shortcode-input" value="${shortcode}" readonly />
	                                <button class="button button-small bp-copy-button" data-code="${shortcode}">Copy</button>
	                            </div>
	                            <div class="shortcode-row">
	                                <label>Subsection Tiles:</label>
	                                <input type="text" class="bp-shortcode-input" value="${tilesShortcode}" readonly />
	                                <button class="button button-small bp-copy-button" data-code="${tilesShortcode}">Copy</button>
	                            </div>
	                        </div>
	                    `);

	                    $li.append($shortcodeField);
	                });
	            }

	            // Observe DOM changes after AJAX loads sections
	            const observer = new MutationObserver(() => {
	                injectShortcodeColumn();
	            });

	            const sectionTable = document.querySelector("#sections-table ul");
	            if (sectionTable) {
	                observer.observe(sectionTable, { childList: true, subtree: false });
	            }

	            injectShortcodeColumn(); // initial run

	            // Copy functionality
	            jQuery(document).on("click", ".bp-copy-button", function () {
	                const input = jQuery(this).siblings("input")[0];
	                input.select();
	                input.setSelectionRange(0, 99999); // For mobile support
	                document.execCommand("copy");
	                jQuery(this).text("Copied!");
	                setTimeout(() => jQuery(this).text("Copy"), 1500);
	            });
	        });
	    ');
	}

	public function footer_text( $text ) {
		if( get_current_screen()->parent_base != $this->slug ) return $text;

		return sprintf( __( 'Built with %1$s by the folks at <a href="%2$s" target="_blank">Codexpert, Inc</a>.' ), '&hearts;', 'https://codexpert.io' );
	}

	public function modal() {
		echo '
		<div id="plugin-client-modal" style="display: none">
			<img id="plugin-client-modal-loader" src="' . esc_attr( BCGD_ASSET . '/img/loader.gif' ) . '" />
		</div>';
	}
}