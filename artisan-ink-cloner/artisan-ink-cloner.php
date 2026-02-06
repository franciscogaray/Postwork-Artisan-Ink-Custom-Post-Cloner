<?php
/**
 * Plugin Name: Artisan & Ink Post Cloner
 * Description: Lightweight post/page/product duplicator for botanical POD launches.
 * Version: 1.0.0
 * Author: Francisco Garay
 * License: GPL2
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Main Cloner Class
 */
class Artisan_Ink_Cloner {

    public function __construct() {
        // Add action links to the list table
        add_filter('post_row_actions', [$this, 'add_duplicate_link'], 10, 2);
        add_filter('page_row_actions', [$this, 'add_duplicate_link'], 10, 2);

        // Handle the duplication request
        add_action('admin_action_artisan_duplicate_post', [$this, 'handle_duplication_request']);

        // Admin notices for success/failure
        add_action('admin_notices', [$this, 'display_admin_notices']);
    }

    /**
     * Add "Duplicate" link to row actions
     */
    public function add_duplicate_link($actions, $post) {
        // Security: Check permissions and allowed types
        if (!current_user_can('edit_posts', $post->ID)) {
            return $actions;
        }

        $allowed_types = ['post', 'page', 'product'];
        if (!in_array($post->post_type, $allowed_types)) {
            return $actions;
        }

        $url = wp_nonce_url(
            admin_url('admin.php?action=artisan_duplicate_post&post=' . $post->ID),
            'artisan_duplicate_' . $post->ID
        );

        $actions['duplicate'] = '<a href="' . $url . '" title="Duplicate this item" rel="permalink">Duplicate</a>';
        return $actions;
    }

    /**
     * Core Duplication Logic
     */
    public function handle_duplication_request() {
        if (!isset($_GET['post']) || !isset($_GET['_wpnonce'])) {
            return;
        }

        $post_id = absint($_GET['post']);

        // Verify nonce and permissions
        if (!wp_verify_nonce($_GET['_wpnonce'], 'artisan_duplicate_' . $post_id) || !current_user_can('edit_posts', $post_id)) {
            wp_die('Unauthorized access.');
        }

        $post = get_post($post_id);
        if (!$post) {
            wp_die('Post not found.');
        }

        // 1. Create the new post object
        $new_post_args = [
            'post_title'   => $post->post_title . ' (Copy)',
            'post_content' => $post->post_content,
            'post_excerpt' => $post->post_excerpt,
            'post_status'  => 'draft',
            'post_type'    => $post->post_type,
            'post_author'  => get_current_user_id(),
            'post_parent'  => $post->post_parent,
        ];

        $new_post_id = wp_insert_post($new_post_args);

        if ($new_post_id) {
            // 2. Duplicate Taxonomies (Categories/Tags)
            $taxonomies = get_object_taxonomies($post->post_type);
            foreach ($taxonomies as $taxonomy) {
                $terms = wp_get_object_terms($post_id, $taxonomy, ['fields' => 'slugs']);
                wp_set_object_terms($new_post_id, $terms, $taxonomy);
            }

            // 3. Duplicate Metadata (Custom Fields/SKUs)
            $meta_data = get_post_custom($post_id);
            foreach ($meta_data as $key => $values) {
                foreach ($values as $value) {
                    add_post_meta($new_post_id, $key, maybe_unserialize($value));
                }
            }

            // Redirect to the new draft
            wp_redirect(admin_url('post.php?action=edit&post=' . $new_post_id . '&cloned=success'));
            exit;
        } else {
            wp_die('Error creating duplicate post.');
        }
    }

    /**
     * Success Message
     */
    public function display_admin_notices() {
        if (isset($_GET['cloned']) && $_GET['cloned'] == 'success') {
            echo '<div class="updated notice is-dismissible"><p>Item duplicated successfully as a Draft.</p></div>';
        }
    }
}

new Artisan_Ink_Cloner();