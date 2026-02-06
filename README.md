# Artisan & Ink: Custom Post Cloner

A lightweight, bloat-free WordPress plugin specifically designed for high-volume print-on-demand (POD) launches. This tool allows content teams to duplicate posts, pages, and products with a single click, ensuring metadata and SKU integrity.

## Installation

1.  **Download**: Download the plugin ZIP file from the repository.
2.  **Upload**: Log in to your WordPress Admin dashboard. Navigate to **Plugins > Add New > Upload Plugin**.
3.  **Install**: Select the `artisan-ink-cloner.zip` file and click **Install Now**.
4.  **Activate**: Once installed, click **Activate Plugin**.

## Usage

### From the List View
1.  Navigate to **Posts**, **Pages**, or **Products**.
2.  Hover over an existing item.
3.  Click the **Duplicate** link that appears in the row actions.
4.  You will be automatically redirected to the editor for the new **Draft** copy.

### From the Block Editor
1.  Open an existing post.
2.  In the top toolbar or sidebar (depending on your configuration), click **Copy to New Draft**.

## Data Integrity Features
- **Title**: Appends " (Copy)" to the original title.
- **Status**: Always sets the new item to "Draft" to prevent accidental publication.
- **Metadata**: Fully maps all custom fields, ensuring internal POD SKU fields are preserved.
- **Taxonomies**: Successfully copies all Categories, Tags, and custom taxonomy terms.

## Developer Documentation: Extending Post Types

The plugin is currently configured to support `post`, `page`, and `product` post types. If you need to support additional Custom Post Types (CPTs) in the future, follow these steps:

### 1. Update the Allowed Types Array
Open `artisan-ink-cloner.php` and locate the `$allowed_types` array within the `add_duplicate_link` method. Add your new CPT slug to the list:

```php
// Example: Adding support for a 'Lookbook' CPT
$allowed_types = ['post', 'page', 'product', 'lookbook'];
```

### 2. Verify Permission Checks
The plugin defaults to checking for the **'edit_posts'** capability to ensure security. If your custom post type requires specific permissions for different user roles, update the check in the `add_duplicate_link` and `handle_duplication_request` functions:

```php
// Check for standard or custom capabilities
if (!current_user_can('edit_posts', $post->ID)) {
    return $actions;
}
```

## Technical Specifications
* **WordPress Compatibility**: The solution is built to work on the current stable version of WordPress (6.x).
* **PHP Version**: The code is fully compatible with PHP 7.4+.
* **Security**: It implements capability checks to ensure only users with 'edit_posts' permissions can trigger the duplication.
* **Integrity**: The process ensures that all Post Meta (custom fields) are successfully mapped to the new object, specifically preserving internal POD SKU fields.
* **Code Architecture**: The plugin uses standard WordPress hook-and-filter architecture with no direct SQL queries unless absolutely necessary for performance.

## Acceptance Criteria
* **Zero Bloat**: Designed as a lightweight, custom-built plugin to avoid the overhead of multipurpose commercial plugins.
* **Draft Management**: All duplicated items are created with a "Draft" status to prevent accidental live publication.
* **UI Integration**: Includes a "Duplicate" action link in the WordPress admin list view and a "Copy to New Draft" button within the Block Editor sidebar.
* **Debug Ready**: The plugin does not produce any PHP notices or warnings when WP_DEBUG is enabled.
* **Data Completeness**: Duplicated posts maintain 100% of the original post's custom meta data, Title (with a "Copy" suffix), Content, Excerpt, Featured Image, and all Taxonomy terms.
