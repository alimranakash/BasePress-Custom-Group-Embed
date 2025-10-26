<?php
/**
 * All Shortcode related functions
 */
namespace Worzen\Basepress_Custom_Group_Display\App;
use Worzen\Basepress_Custom_Group_Display\Helper;
use Codexpert\Plugin\Base;

/**
 * if accessed directly, exit.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * @package Plugin
 * @subpackage Shortcode
 * @author Codexpert <hi@codexpert.io>
 */
class Shortcode extends Base {

    public $plugin;

    /**
     * Constructor function
     */
    public function __construct( $plugin ) {
        $this->plugin   = $plugin;
        $this->slug     = $this->plugin['TextDomain'];
        $this->name     = $this->plugin['Name'];
        $this->version  = $this->plugin['Version'];
    }

    public function basepress_custom_group( $atts ) {
        $atts = shortcode_atts([
            'slug' => '',
        ], $atts);

        if ( empty( $atts['slug'] ) ) {
            return '<p>No section slug provided.</p>';
        }

        // Step 1: Get the section term
        $term = get_term_by( 'slug', sanitize_title( $atts['slug'] ), 'knowledgebase_cat' );
        if ( ! $term || is_wp_error( $term ) ) {
            return '<p>Section not found.</p>';
        }

        // Step 2: Section data
        $section = [
            'name'        => $term->name,
            'permalink'   => get_term_link( $term ),
            'icon'        => get_term_meta( $term->term_id, 'basepress_section_icon', true ),
            'posts'       => [],
            'sub_sections'=> [],
        ];

        // Step 3: Query and fill section posts
        $args = [
            'post_type'      => 'knowledgebase',
            'post_status'    => 'publish',
            'posts_per_page' => 6,
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
            'tax_query'      => [
                [
                    'taxonomy' => 'knowledgebase_cat',
                    'field'    => 'term_id',
                    'terms'    => $term->term_id,
                ],
            ],
        ];

        $query = new \WP_Query( $args );

        if ( $query->have_posts() ) {
            while ( $query->have_posts() ) {
                $query->the_post();
                $section['posts'][] = [
                    'ID'    => get_the_ID(),
                    'title' => get_the_title(),
                    'link'  => get_the_permalink(),
                    'icon'  => get_post_meta( get_the_ID(), 'basepress_post_icon', true ),
                ];
            }
            wp_reset_postdata();
        }

        // Step 4: Get sub-sections (child terms)
        $children = get_terms([
            'taxonomy'   => 'knowledgebase_cat',
            'parent'     => $term->term_id,
            'hide_empty' => false,
        ]);

        if ( ! is_wp_error( $children ) ) {
            foreach ( $children as $child ) {
                $section['sub_sections'][] = [
                    'name'  => $child->name,
                    'permalink' => get_term_link( $child ),
                    'icon'  => get_term_meta( $child->term_id, 'basepress_section_icon', true ),
                ];
            }
        }

        // Step 5: Prepare output
        ob_start();
        ?>
        <div class="bpress-grid">

            <div class="bpress-section bpress-col">

                <div class="bpress-card bpress-section fix-height">

                    <!-- Section Title -->
                    <h2 class="bpress-card-header show-icon">
                        <span class="dashicons dashicons-admin-generic"></span>
                        <a href="<?php echo esc_url( $section['permalink'] ); ?>">
                            <?php echo esc_html( $section['name'] ); ?>
                            <span class="bpress-post-count">(<?php echo count( $section['posts'] ); ?>)</span>
                        </a>
                    </h2>

                    <!-- Post and Sub-section List -->
                    <ul class="bpress-section-list bpress-card-body">
                        <?php foreach ( $section['posts'] as $article ) : ?>
                            <li class="bpress-post-link show-icon">
                                <span class="dashicons dashicons-media-text"></span>
                                <a href="<?php echo esc_url( $article['link'] ); ?>">
                                    <?php echo esc_html( $article['title'] ); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>

                        <?php foreach ( $section['sub_sections'] as $sub ) : ?>
                            <li class="bpress-post-link show-icon">
                                <span class="dashicons dashicons-category"></span>
                                <a href="<?php echo esc_url( $sub['permalink'] ); ?>">
                                    <?php echo esc_html( $sub['name'] ); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <!-- View All -->
                    <a href="<?php echo esc_url( $section['permalink'] ); ?>">
                        <span class="bpress-card-footer">
                            View all (<?php echo count( $section['posts'] ); ?>)
                        </span>
                    </a>

                </div>
            </div>

        </div>
        <?php
        return ob_get_clean();
    }


    /**
     * New shortcode for displaying subsection tiles
     * Usage: [bp_group_tiles slug="parent-section-slug"]
     */
    public function basepress_custom_group_tiles( $atts ) {
        $atts = shortcode_atts([
            'slug'    => '',
            'columns' => '2', // Default to 3 columns on desktop
        ], $atts);

        if ( empty( $atts['slug'] ) ) {
            return '<p>No section slug provided.</p>';
        }

        // Step 1: Get the parent section term
        $parent_term = get_term_by( 'slug', sanitize_title( $atts['slug'] ), 'knowledgebase_cat' );
        if ( ! $parent_term || is_wp_error( $parent_term ) ) {
            return '<p>Parent section not found.</p>';
        }

        // Step 2: Get child subsections
        $child_terms = get_terms([
            'taxonomy'   => 'knowledgebase_cat',
            'parent'     => $parent_term->term_id,
            'hide_empty' => false,
            'orderby'    => 'menu_order',
            'order'      => 'ASC',
        ]);

        if ( empty( $child_terms ) || is_wp_error( $child_terms ) ) {
            return '<p>No subsections found for this section.</p>';
        }

        // Step 3: Process each subsection and get article counts
        $subsections = [];
        foreach ( $child_terms as $child_term ) {
            // Count posts for this subsection
            $args = [
                'post_type'      => 'knowledgebase',
                'post_status'    => 'publish',
                'posts_per_page' => -1,
                'tax_query'      => [
                    [
                        'taxonomy' => 'knowledgebase_cat',
                        'field'    => 'term_id',
                        'terms'    => $child_term->term_id,
                    ],
                ],
            ];
            $query = new \WP_Query( $args );

            $subsections[] = (object) [
                'ID'          => $child_term->term_id,
                'name'        => $child_term->name,
                'slug'        => $child_term->slug,
                'description' => $child_term->description,
                'permalink'   => get_term_link( $child_term ),
                'icon'        => '', // you can later replace with meta if needed
                'posts_count' => $query->found_posts,
            ];
            wp_reset_postdata();
        }

        if ( empty( $subsections ) ) {
            return '<p>No subsection data could be loaded.</p>';
        }

        // Step 4: Generate tile output
        $columns   = intval( $atts['columns'] );
        $col_class = 'bpress-col-' . $columns; // Simple column class

        ob_start();
        ?>
        <div class="bpress-tiles-container">
            <?php foreach ( $subsections as $subsection ) :
                $bpkb_show_icon     = function_exists( 'basepress_show_section_icon' ) ? basepress_show_section_icon() : false;
                $bpkb_section_class = $bpkb_show_icon ? ' show-icon' : '';

                echo do_shortcode( '[bp_group slug="' . esc_attr( $subsection->slug ) . '"]' );
            endforeach; ?>
        </div>
        <?php
        return ob_get_clean();

    }


    /**
     * Get column class based on number of columns
     */
    private function get_column_class($columns) {
        switch ($columns) {
            case 2:
                return 'bpress-col-6'; // 50% width
            case 4:
                return 'bpress-col-3'; // 25% width
            case 6:
                return 'bpress-col-2'; // 16.66% width
            case 3:
            default:
                return 'bpress-col-4'; // 33.33% width
        }
    }
}