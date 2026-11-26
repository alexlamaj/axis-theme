<?php

require_once get_theme_file_path('inc/axis-links.php');
require_once get_theme_file_path('inc/whx-popup.php');




// Theme Support //

function axis_theme_setup()
{



    add_theme_support('title-tag');

    add_theme_support('post-thumbnails');


    
    register_nav_menus(array(



        'primary' => __('Main Menu', 'axis-theme'),

        'footer_nav' => __('Footer Nav Menu', 'axis-theme'),

        'useful_links' => __('Useful Links', 'axis-theme'),

        'or_nav' => __('Operating Rooms Nav', 'axis-theme'),

        'or_footer' => __('OR Footer Nav', 'axis-theme'),

        'axis_nav' => __('Healthcare Nav', 'axis-theme'),

        'policies' => __('Policies', 'axis-theme')

    ));
}

add_action('after_setup_theme', 'axis_theme_setup');

/////////////////////////////////////////////////////////////////////////



// CSS and JavaScript Implementation //

function axis_asset_version($path)
{
    $file = get_theme_file_path($path);
    return file_exists($file) ? (string) filemtime($file) : wp_get_theme()->get('Version');
}

function axis_enqueue_scripts()
{



    wp_enqueue_style('axis-custom-style', get_template_directory_uri() . '/css/custom-styles.css', array(), axis_asset_version('css/custom-styles.css'), 'all');

    wp_enqueue_script('axis-custom-script', get_template_directory_uri() . '/js/custom-script.js', array(), axis_asset_version('js/custom-script.js'), true);



    wp_localize_script('axis-custom-script', 'demo_ajax_obj', array(

        'ajax_url' => admin_url('admin-ajax.php'),

        'nonce' => wp_create_nonce('demo_request_nonce'),

        'or_nonce' => wp_create_nonce('or_contact_nonce')

    ));
}

add_action('wp_enqueue_scripts', 'axis_enqueue_scripts');

/////////////////////////////////////////////////////////////////////////

// CSS and JavaScript Implementation for Operating Rooms Sub-Sites //
function axis_enqueue_or_assets()
{

    $current_template = get_page_template_slug();
    $or_template = ($current_template && strpos($current_template, 'operating-rooms/') === 0);
    $or_cpt = is_singular('operating-room') || is_post_type_archive('operating-room');

    if ($or_template || $or_cpt) {

        wp_enqueue_style(
            'axis-or-css',
            get_template_directory_uri() . '/css/custom-styles-or.css',
            array(),
            axis_asset_version('css/custom-styles-or.css'),
            'all'
        );

        wp_enqueue_script(
            'axis-or-js',
            get_template_directory_uri() . '/js/custom-script-or.js',
            array(),
            axis_asset_version('js/custom-script-or.js'),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'axis_enqueue_or_assets');
/////////////////////////////////////////////////////////////////////////

// Custom Post Types for Projects Page and News Page //
function axis_register_custom_post_types()
{



    register_post_type('project', array(



        'labels' => array(

            'name' => __('Projects', 'axis-theme'),

            'singular_name' => __('Project', 'axis-theme')

        ),



        'public' => true,

        'has_archive' => true,

        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),

        'show_in_rest' => true,

        'menu_icon' => 'dashicons-building'



    ));



    register_taxonomy('project_category', array('project'), array(



        'labels' => array(

            'name' => __('Project Categories', 'axis-theme'),

            'singular_name' => __('Project Category', 'axis-theme'),

            'search_items' => __('Search Project Categories', 'axis-theme'),

            'all_items' => __('All Project Categories', 'axis-theme'),

            'edit_item' => __('Edit Project Category', 'axis-theme'),

            'update_item' => __('Update Project Category', 'axis-theme'),

            'add_new_item' => __('Add New Project Category', 'axis-theme'),

            'new_item_name' => __('New Project Category Name', 'axis-theme'),

            'menu_name' => __('Project Categories', 'axis-theme'),

        ),



        'hierarchical' => true,

        'show_ui' => true,

        'show_admin_column' => true,

        'show_in_rest' => true,

        'rewrite' => array('slug' => 'project-category')



    ));



    register_post_type('news', array(



        'labels' => array(

            'name' => __('News'),

            'singular_name' => __('News Post')

        ),



        'public' => true,

        'has_archive' => true,

        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),

        'show_in_rest' => true,

        'menu_icon' => 'dashicons-megaphone'



    ));



    register_taxonomy('news_category', array('news'), array(



        'labels' => array(

            'name' => __('News Categories', 'axis-theme'),

            'singular_name' => __('News Category', 'axis-theme'),

            'search_items' => __('Search News Categories', 'axis-theme'),

            'all_items' => __('All News Categories', 'axis-theme'),

            'edit_item' => __('Edit News Category', 'axis-theme'),

            'update_item' => __('Update News Category', 'axis-theme'),

            'add_new_item' => __('Add New News Category', 'axis-theme'),

            'new_item_name' => __('New News Category Name', 'axis-theme'),

            'menu_name' => __('News Categories', 'axis-theme')

        ),



        'hierarchical' => true,

        'show_ui' => true,

        'show_admin_column' => true,

        'show_in_rest' => true,

        'rewrite' => array('slug' => 'news-category')



    ));
}
add_action('init', 'axis_register_custom_post_types');



/// Custom Meta Box for Projects (Client and Location) //
function axis_projects_meta_boxes()
{
 
    add_meta_box(
        'project_details_box',
        'Project Details',
        'axis_render_project_meta_box',
        'project',
        'side',
        'default'
    );
 
    add_meta_box(
        'project_gallery_box',
        'Project Gallery',
        'axis_render_project_gallery_meta_box',
        'project',
        'normal',
        'default'
    );
};
 
add_action('add_meta_boxes', 'axis_projects_meta_boxes');
 
 
// Render the input fields for Client and Location //
function axis_render_project_meta_box($post)
{
 
    $client = get_post_meta($post->ID, '_axis_project_client', true);
    $location = get_post_meta($post->ID, '_axis_project_location', true);
 
    wp_nonce_field('axis_save_project_meta', 'axis_project_meta_nonce');
?>
 
    <p>
        <label for="axis_project_client"><strong>Client Name</strong></label><br>
        <input type="text" id="axis_project_client" name="axis_project_client" value="<?php echo esc_attr($client); ?>"
            style="width: 100%;">
    </p>
 
    <p>
        <label for="axis_project_location"><strong>Location</strong></label><br>
        <input type="text" id="axis_project_location" name="axis_project_location"
            value="<?php echo esc_attr($location); ?>" style="width: 100%;">
    </p>
 
<?php
 
};
 
// Project Gallery Meta Box //
function axis_render_project_gallery_meta_box($post)
{
 
    $gallery_ids = get_post_meta($post->ID, '_axis_project_gallery', true);
    $gallery_arr = ! empty($gallery_ids) ? explode(',', $gallery_ids) : array();
?>
 
    <div id="axis_project_gallery_container" style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 10px;">
        <?php
        if (! empty($gallery_arr)) {
            foreach ($gallery_arr as $img_id) {
                $image_url = wp_get_attachment_image_url($img_id, 'thumbnail');
                if ($image_url) {
                    echo '<div class="gallery-image-wrapper" data-id="' . esc_attr($img_id) . '" style="position: relative; display: inline-block; cursor: move;">';
                    echo '<img src="' . esc_url($image_url) . '" style="width:100px; height:100px; object-fit:cover; border:1px solid #ccc; border-radius:4px;" />';
                    echo '<a href="#" class="remove-gallery-image" style="position:absolute; top:2px; right:2px; background:#e74c3c; color:var(--color-white); text-decoration:none; border-radius:50%; width:20px; height:20px; text-align:center; line-height:18px; font-weight:bold;">&times;</a>';
                    echo '</div>';
                }
            }
        }
        ?>
    </div>
    <input type="hidden" id="axis_project_gallery_ids" name="axis_project_gallery_ids" value="<?php echo esc_attr($gallery_ids); ?>">
    <button type="button" class="button button-secondary"
        id="axis_project_gallery_upload_btn"><?php _e('Add Media Gallery', 'axis-theme'); ?></button>
 
<?php
 
}
 
 
// Saving the values of Client and Location //
function axis_save_project_meta($post_id)
{
 
    if (!isset($_POST['axis_project_meta_nonce']) || !wp_verify_nonce($_POST['axis_project_meta_nonce'], 'axis_save_project_meta')) {
        return;
    }
 
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
 
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
 
    if (isset($_POST['axis_project_client'])) {
        update_post_meta($post_id, '_axis_project_client', sanitize_text_field($_POST['axis_project_client']));
    }
 
    if (isset($_POST['axis_project_location'])) {
        update_post_meta($post_id, '_axis_project_location', sanitize_text_field($_POST['axis_project_location']));
    }
 
    if (isset($_POST['axis_project_gallery_ids'])) {
        $raw_ids = explode(',', sanitize_text_field($_POST['axis_project_gallery_ids']));
        $clean_ids = array_unique(array_filter(array_map('absint', $raw_ids)));
        update_post_meta($post_id, '_axis_project_gallery', implode(',', $clean_ids));
    }
};
 
add_action('save_post', 'axis_save_project_meta');
 
// Enqueue Scripts for Media Library Viewing //
function axis_enqueue_project_admin_scripts($hook)
{
 
    global $post_type;
 
    if (('post.php' === $hook || 'post-new.php' === $hook) && 'project' === $post_type) {
        wp_enqueue_media();
 
        $custom_js = "
        jQuery(document).ready(function($) {
            var frame;
            var container = $('#axis_project_gallery_container');
            var input = $('#axis_project_gallery_ids');
 
            function syncIds() {
                var ids = container.children('.gallery-image-wrapper').map(function() {
                    return $(this).data('id');
                }).get();
                input.val(ids.join(','));
            }
 
            container.sortable({
                items: '.gallery-image-wrapper',
                cursor: 'move',
                tolerance: 'pointer',
                update: syncIds
            });
 
            $('#axis_project_gallery_upload_btn').on('click', function(e) {
                e.preventDefault();
 
                if (frame) {
                    frame.open();
                    return;
                }
 
                frame = wp.media({
                    title: 'Select Project Images',
                    button: { text: 'Add to Gallery' },
                    library: { type: 'image' },
                    multiple: true
                });
 
                frame.on('select', function() {
                    var selection = frame.state().get('selection');
                    var currentIds = input.val() ? input.val().split(',') : [];
 
                    selection.each(function(attachment) {
                        attachment = attachment.toJSON();
                        var idStr = attachment.id.toString();
 
                        if (currentIds.indexOf(idStr) === -1) {
                            currentIds.push(idStr);
                            var imgUrl = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
                            container.append(
                                '<div class=\"gallery-image-wrapper\" data-id=\"' + attachment.id + '\" style=\"position:relative; display:inline-block; cursor:move;\">' +
                                '<img src=\"' + imgUrl + '\" style=\"width:100px; height:100px; object-fit:cover; border:1px solid #ccc; border-radius:4px;\" />' +
                                '<a href=\"#\" class=\"remove-gallery-image\" style=\"position:absolute; top:2px; right:2px; background:#e74c3c; color:var(--color-white); text-decoration:none; border-radius:50%; width:20px; height:20px; text-align:center; line-height:18px; font-weight:bold;\">&times;</a>' +
                                '</div>'
                            );
                        }
                    });
 
                    syncIds();
                });
 
                frame.open();
            });
 
            container.on('click', '.remove-gallery-image', function(e) {
                e.preventDefault();
                $(this).closest('.gallery-image-wrapper').remove();
                syncIds();
            });
        });
        ";
 
        wp_add_inline_script('media-editor', $custom_js);
    }
}
 
add_action('admin_enqueue_scripts', 'axis_enqueue_project_admin_scripts');
 
// Render Project Gallery //
function axis_get_project_gallery($post_id = null)
{
 
    $gallery_ids = get_post_meta($post_id ? $post_id : get_the_ID(), '_axis_project_gallery', true);
 
    return ! empty($gallery_ids) ? array_map('absint', explode(',', $gallery_ids)) : array();
}
/////////////////////////////////////////////////////////////////////////

// CPT for Operating Rooms Registration //
function axis_operating_rooms_cpt()
{

    $labels = array(
        'name'               => _x('Operating Rooms', 'Post Type General Name', 'axis-theme'),
        'singular_name'      => _x('Operating Room', 'Post Type Singular Name', 'axis-theme'),
        'menu_name'          => __('Operating Rooms', 'axis-theme'),
        'name_admin_bar'     => __('Operating Room', 'axis-theme'),
        'all_items'          => __('All Operating Rooms', 'axis-theme'),
        'add_new_item'       => __('Add New Operating Room', 'axis-theme'),
        'new_item'           => __('New Operating Room', 'axis-theme'),
        'edit_item'          => __('Edit Operating Room', 'axis-theme'),
        'update_item'        => __('Update Operating Room', 'axis-theme'),
        'view_item'          => __('View Operating Room', 'axis-theme'),
        'search_items'       => __('Search Operating Rooms', 'axis-theme'),
        'not_found'          => __('Not found', 'axis-theme'),
        'not_found_in_trash' => __('Not found in trash', 'axis-theme'),
    );

    $args = array(
        'label'               => __('Operating Room', 'axis-theme'),
        'labels'              => $labels,
        'supports'            => array('title', 'editor', 'thumbnail', 'excerpt', 'revisions'),
        'hierarchical'        => false,
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 20,
        'menu_icon'           => 'dashicons-portfolio',
        'show_in_admin_bar'   => true,
        'show_in_nav_menus'   => true,
        'can_export'          => true,
        'has_archive'         => true,
        'rewrite'             => array('slug' => 'operating-rooms'),
        'exclude_from_search' => false,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
        'show_in_rest'        => true,
    );

    register_post_type('operating-room', $args);
}
add_action('init', 'axis_operating_rooms_cpt', 0);


// Operating Rooms CPT Meta Boxes //
function or_cpt_meta_boxes()
{

    add_meta_box('or_details_meta_box', __('Operating Room Details', 'axis-theme'), 'or_cpt_render_details_meta_box', 'operating-room', 'normal', 'high');
    add_meta_box('or_systems_meta_box', __('Systems Used', 'axis-theme'), 'or_cpt_render_systems_meta_box', 'operating-room', 'normal', 'default');
    add_meta_box('or_gallery_meta_box', __('Gallery', 'axis-theme'), 'or_cpt_render_gallery_meta_box', 'operating-room', 'normal', 'default');
}
add_action('add_meta_boxes', 'or_cpt_meta_boxes');


// Render Details Meta Box //
function or_cpt_render_details_meta_box($post)
{

    wp_nonce_field('save_or_meta', 'or_meta_nonce');

    $client   = get_post_meta($post->ID, '_or_client', true);
    $location = get_post_meta($post->ID, '_or_location', true);
    $sector   = get_post_meta($post->ID, '_or_sector', true);
?>

    <p>
        <label for="or_client"><strong><?php _e('Client', 'axis-theme'); ?></strong></label><br>
        <input type="text" id="or_client" name="or_client" value="<?php echo esc_attr($client); ?>" class="widefat">
    </p>
    <p>
        <label for="or_location"><strong><?php _e('Location', 'axis-theme'); ?></strong></label><br>
        <input type="text" id="or_location" name="or_location" value="<?php echo esc_attr($location); ?>" class="widefat">
    </p>
    <p>
        <strong><?php _e('Sector', 'axis-theme'); ?></strong><br>
        <label>
            <input type="radio" name="or_sector" value="Private" <?php checked($sector, 'Private'); ?>>
            <?php _e('Private', 'axis-theme'); ?>
        </label>
        &nbsp;&nbsp;
        <label>
            <input type="radio" name="or_sector" value="Public" <?php checked($sector, 'Public'); ?>>
            <?php _e('Public', 'axis-theme'); ?>
        </label>
    </p>

<?php

}


// Render Systems Meta Box //
function or_cpt_render_systems_meta_box($post)
{

    $saved_systems = get_post_meta($post->ID, '_or_systems', true);
    if (! is_array($saved_systems)) {
        $saved_systems = array();
    }

    $available_systems = array(
        'VAELMA Modular Walls',
        'Ceiling',
        'Floor System',
        'Hermetic Doors',
        'Surgical Lights',
        'Recessed LED Lighting',
        'Laminar Flow System',
        'Medical Gases',
        'Control Panel',
        'Integration System',
        'Scrub Units',
    );

    echo '<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">';
    foreach ($available_systems as $system) {
        $checked = in_array($system, array_map('axis_or_system_label', $saved_systems), true) ? 'checked="checked"' : '';
        echo '<label>';
        echo '<input type="checkbox" name="or_systems[]" value="' . esc_attr($system) . '" ' . $checked . '> ';
        echo esc_html($system);
        echo '</label>';
    }

    echo '</div>';
}


// Render Gallery Meta Box //
function or_cpt_render_gallery_meta_box($post)
{

    $gallery_ids = get_post_meta($post->ID, '_or_gallery', true);
    $gallery_arr = ! empty($gallery_ids) ? explode(',', $gallery_ids) : array();
?>

    <div id="or_gallery_container" style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 10px;">
        <?php
        if (! empty($gallery_arr)) {
            foreach ($gallery_arr as $img_id) {
                $image_url = wp_get_attachment_image_url($img_id, 'thumbnail');
                if ($image_url) {
                    echo '<div class="gallery-image-wrapper" data-id="' . esc_attr($img_id) . '" style="position: relative; display: inline-block;">';
                    echo '<img src="' . esc_url($image_url) . '" style="width:100px; height:100px; object-fit:cover; border:1px solid #ccc; border-radius:4px;" />';
                    echo '<a href="#" class="remove-gallery-image" style="position:absolute; top:2px; right:2px; background:#e74c3c; color:var(--color-white); text-decoration:none; border-radius:50%; width:20px; height:20px; text-align:center; line-height:18px; font-weight:bold;">&times;</a>';
                    echo '</div>';
                }
            }
        }
        ?>
    </div>
    <input type="hidden" id="or_gallery_ids" name="or_gallery_ids" value="<?php echo esc_attr($gallery_ids); ?>">
    <button type="button" class="button button-secondary"
        id="or_gallery_upload_btn"><?php _e('Add Media Gallery', 'axis-theme'); ?></button>

<?php

}


// Save Custom Meta Box Data //
function custom_save_or_meta_data($post_id)
{

    if (! isset($_POST['or_meta_nonce']) || ! wp_verify_nonce($_POST['or_meta_nonce'], 'save_or_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (isset($_POST['post_type']) && 'operating-room' === $_POST['post_type']) {

        if (! current_user_can('edit_post', $post_id)) {
            return;
        }
    }

    if (isset($_POST['or_client'])) {
        update_post_meta($post_id, '_or_client', sanitize_text_field($_POST['or_client']));
    }

    if (isset($_POST['or_location'])) {
        update_post_meta($post_id, '_or_location', sanitize_text_field($_POST['or_location']));
    }

    if (isset($_POST['or_sector'])) {

        $sector = in_array($_POST['or_sector'], array('Private', 'Public'), true) ? $_POST['or_sector'] : '';
        update_post_meta($post_id, '_or_sector', $sector);
    }

    if (isset($_POST['or_systems']) && is_array($_POST['or_systems'])) {

        $sanitized_systems = array_map('sanitize_text_field', $_POST['or_systems']);
        update_post_meta($post_id, '_or_systems', $sanitized_systems);
    } else {

        delete_post_meta($post_id, '_or_systems');
    }

    if (isset($_POST['or_gallery_ids'])) {

        $raw_ids   = explode(',', $_POST['or_gallery_ids']);
        $clean_ids = array_filter(array_map('absint', $raw_ids));
        update_post_meta($post_id, '_or_gallery', implode(',', $clean_ids));
    }
}
add_action('save_post_operating-room', 'custom_save_or_meta_data');


// Enqueue Admin Scripts for WP Media Uploader //
function custom_enqueue_or_admin_scripts($hook)
{

    global $post_type;

    if (('post.php' === $hook || 'post-new.php' === $hook) && 'operating-room' === $post_type) {
        wp_enqueue_media();

        $custom_js = "
        jQuery(document).ready(function($) {
            var frame;
            var container = $('#or_gallery_container');
            var input = $('#or_gallery_ids');

            $('#or_gallery_upload_btn').on('click', function(e) {
                e.preventDefault();

                if (frame) {
                    frame.open();
                    return;
                }

                frame = wp.media({
                    title: 'Select Operating Room Images',
                    button: { text: 'Add to Gallery' },
                    multiple: true
                });

                frame.on('select', function() {
                    var selection = frame.state().get('selection');
                    var currentIds = input.val() ? input.val().split(',') : [];

                    selection.each(function(attachment) {
                        attachment = attachment.toJSON();
                        var idStr = attachment.id.toString();

                        if (currentIds.indexOf(idStr) === -1) {
                            currentIds.push(idStr);
                            var imgUrl = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
                            container.append(
                                '<div class=\"gallery-image-wrapper\" data-id=\"' + attachment.id + '\" style=\"position:relative; display:inline-block;\">' +
                                '<img src=\"' + imgUrl + '\" style=\"width:100px; height:100px; object-fit:cover; border:1px solid #ccc; border-radius:4px;\" />' +
                                '<a href=\"#\" class=\"remove-gallery-image\" style=\"position:absolute; top:2px; right:2px; background:#e74c3c; color:var(--color-white); text-decoration:none; border-radius:50%; width:20px; height:20px; text-align:center; line-height:18px; font-weight:bold;\">&times;</a>' +
                                '</div>'
                            );
                        }
                    });

                    input.val(currentIds.join(','));
                });

                frame.open();
            });

            container.on('click', '.remove-gallery-image', function(e) {
                e.preventDefault();
                var wrapper = $(this).closest('.gallery-image-wrapper');
                var idToRemove = wrapper.data('id').toString();
                wrapper.remove();

                var currentIds = input.val().split(',').filter(Boolean);
                var updatedIds = currentIds.filter(function(id) { return id !== idToRemove; });
                input.val(updatedIds.join(','));
            });
        });
        ";

        wp_add_inline_script('media-editor', $custom_js);
    }
}
add_action('admin_enqueue_scripts', 'custom_enqueue_or_admin_scripts');
/////////////////////////////////////////////////////////////////////////

// Fetch Media Library //
function axis_svg_viewbox($svg)
{
    if (!preg_match('/<svg\b[^>]*>/i', $svg, $tag) || preg_match('/\sviewBox\s*=/i', $tag[0])) {
        return $svg;
    }

    if (!preg_match('/\swidth\s*=\s*["\']?\s*([\d.]+)(?:px)?\s*["\'\s\/>]/i', $tag[0], $width) || !preg_match('/\sheight\s*=\s*["\']?\s*([\d.]+)(?:px)?\s*["\'\s\/>]/i', $tag[0], $height)) {
        return $svg;
    }

    $new_tag = preg_replace('/^<svg\b/i', '<svg viewBox="0 0 ' . $width[1] . ' ' . $height[1] . '"', $tag[0]);

    return substr_replace($svg, $new_tag, strpos($svg, $tag[0]), strlen($tag[0]));
}

// Medical Equipment Icons //
function axis_equipment_art($key)
{
    $art = array(
        'or-icu'    => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="70 30 500 250" fill="none" aria-hidden="true" focusable="false"><g stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><g transform="translate(60 20)"><path d="M40 30H260M130 30V58M210 30V70"/><ellipse cx="130" cy="78" rx="52" ry="14"/><ellipse cx="130" cy="78" rx="30" ry="7"/><ellipse cx="210" cy="88" rx="38" ry="11"/><circle cx="130" cy="78" r="4" class="accent" fill="#ffba08" stroke="none"/><path d="M104 92L80 168M156 92L180 168M210 99L196 168M210 99L226 168" stroke-opacity="0.55" stroke-dasharray="5 4"/></g><g transform="translate(60 90)"><rect x="60" y="92" width="180" height="16" rx="8"/><rect x="74" y="84" width="60" height="8" rx="3"/><path d="M150 108V160M110 160H190M122 160v10M178 160v10"/><circle cx="238" cy="100" r="4" class="accent" fill="#ffba08" stroke="none"/><path d="M60 100H40M240 100h20" stroke-opacity="0.55" stroke-dasharray="5 4"/></g><g transform="translate(280 20)"><path d="M40 30H260M150 30V70"/><rect x="96" y="70" width="108" height="64" rx="6"/><circle cx="124" cy="96" r="10"/><circle cx="124" cy="96" r="4"/><circle cx="156" cy="96" r="10"/><circle cx="156" cy="96" r="4" class="accent" fill="#ffba08" stroke="none"/><rect x="178" y="86" width="16" height="20" rx="3"/><path d="M110 120h80M150 134v36" stroke-opacity="0.55" stroke-dasharray="5 4"/></g></g></svg>',
        'emergency' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="70 25 500 250" fill="none" aria-hidden="true" focusable="false"><g stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><g transform="translate(125 4.4) scale(1.3)"><rect x="64" y="52" width="172" height="108" rx="8"/><rect x="80" y="66" width="140" height="50" rx="4"/><path d="M90 100l16-14 14 8 18-18 16 12 22-10 24 6" stroke-opacity="0.55" stroke-dasharray="5 4"/><g><circle cx="96" cy="140" r="6"/><circle cx="120" cy="140" r="6"/><circle cx="144" cy="140" r="6"/><circle cx="168" cy="140" r="6"/><circle cx="192" cy="140" r="6"/><circle cx="216" cy="140" r="6" class="accent" fill="#ffba08" stroke="none"/></g><path d="M110 160v12M190 160v12"/></g></g></svg>',
        'pharmacy'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="70 19 500 250" fill="none" aria-hidden="true" focusable="false"><g stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><g transform="translate(28 40)"><rect x="50" y="40" width="200" height="120" rx="6"/><path d="M50 100H250M120 40V160M190 40V160"/><path d="M150 40V70L128 96"/><circle cx="128" cy="96" r="6" class="accent" fill="#ffba08" stroke="none"/><rect x="62" y="112" width="44" height="36" rx="2"/><rect x="134" y="112" width="44" height="36" rx="2"/><rect x="202" y="112" width="36" height="36" rx="2"/></g><g transform="translate(318 34)"><rect x="56" y="44" width="188" height="116" rx="6"/><rect x="72" y="60" width="156" height="64" rx="4"/><path d="M150 60V74M150 74L124 98L162 114"/><circle cx="150" cy="74" r="6"/><rect x="186" y="96" width="20" height="28" rx="3"/><rect x="90" y="104" width="18" height="20" rx="3"/><rect x="56" y="160" width="188" height="16"/><circle cx="228" cy="52" r="4" class="accent" fill="#ffba08" stroke="none"/></g></g></svg>',
    );

    return isset($art[$key]) ? '<span class="axis-svg-icon">' . $art[$key] . '</span>' : '';
}

function axis_equipment_visual($media_slug, $art_key)
{
    if (axis_media_id($media_slug)) {
        return axis_icon($media_slug);
    }

    return axis_equipment_art($art_key);
}

function axis_svg_clean($svg)
{
    $svg = preg_replace('/<\?xml.*?\?>|<!DOCTYPE[^>]*>|<!--.*?-->/is', '', $svg);
    $svg = preg_replace('/<(script|metadata)\b[^>]*>.*?<\/\1>/is', '', $svg);
    $svg = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\')/i', '', $svg);

    return trim($svg);
}

function axis_svg_scope($svg, $prefix)
{
    if (preg_match_all('/\sid\s*=\s*["\']([^"\']+)["\']/i', $svg, $ids)) {
        foreach (array_unique($ids[1]) as $id) {
            $quoted = preg_quote($id, '/');
            $svg = preg_replace('/(\sid\s*=\s*["\'])' . $quoted . '(["\'])/', '${1}' . $prefix . $id . '${2}', $svg);
            $svg = preg_replace('/(url\(\s*["\']?#)' . $quoted . '(["\']?\s*\))/', '${1}' . $prefix . $id . '${2}', $svg);
            $svg = preg_replace('/((?:xlink:)?href\s*=\s*["\']#)' . $quoted . '(["\'])/', '${1}' . $prefix . $id . '${2}', $svg);
            $svg = preg_replace_callback('/<style\b[^>]*>.*?<\/style>/is', function ($style) use ($quoted, $prefix, $id) {
                return preg_replace('/#' . $quoted . '(?![\w-])/', '#' . $prefix . $id, $style[0]);
            }, $svg);
        }
    }

    if (preg_match_all('/\sclass\s*=\s*["\']([^"\']+)["\']/i', $svg, $classes)) {
        $names = array_unique(preg_split('/\s+/', trim(implode(' ', $classes[1]))));

        $svg = preg_replace_callback('/(\sclass\s*=\s*["\'])([^"\']+)(["\'])/i', function ($match) use ($prefix) {
            $tokens = preg_split('/\s+/', trim($match[2]));
            return $match[1] . implode(' ', array_map(function ($token) use ($prefix) {
                return $prefix . $token;
            }, $tokens)) . $match[3];
        }, $svg);

        $svg = preg_replace_callback('/<style\b[^>]*>.*?<\/style>/is', function ($style) use ($names, $prefix) {
            return preg_replace_callback('/\.(-?[_a-zA-Z][\w-]*)/', function ($match) use ($names, $prefix) {
                return in_array($match[1], $names, true) ? '.' . $prefix . $match[1] : $match[0];
            }, $style[0]);
        }, $svg);
    }

    return $svg;
}
////////////////////////////////////////////////////////////////////////////////

// Client Logo Dynamic Fix and Sizing //
function axis_client_logo($slug)
{
    static $count = 0;

    $attachment_id = axis_media_id($slug);

    if (!$attachment_id) {
        return '';
    }

    $name = get_the_title($attachment_id);

    if (get_post_mime_type($attachment_id) === 'image/svg+xml') {
        $file_path = get_attached_file($attachment_id);

        if ($file_path && is_readable($file_path)) {
            $count++;
            $svg = axis_svg_viewbox(axis_svg_scope(axis_svg_clean(file_get_contents($file_path)), 'axl' . $count . '-'));
            $svg = preg_replace('/<svg\b/i', '<svg role="img" aria-label="' . esc_attr($name) . '"', $svg, 1);

            return '<span class="axis-svg-icon">' . $svg . '</span>';
        }
    }

    return wp_get_attachment_image($attachment_id, 'medium', false, array(
        'alt'     => $name,
        'loading' => 'lazy',
    ));
}
////////////////////////////////////////////////////////////////////////////////

function axis_or_system_label($system)
{
    $legacy = array(
        'Lights' => 'Surgical Lights',
        'Modular Walls' => 'VAELMA Modular Walls',
    );

    return isset($legacy[$system]) ? $legacy[$system] : $system;
}

function axis_media_id($slug)
{
    global $wpdb;

    static $cache = array();

    $clean_slug = sanitize_title($slug);

    if ($clean_slug === '') {
        return 0;
    }

    if (!array_key_exists($clean_slug, $cache)) {
        $cache[$clean_slug] = (int) $wpdb->get_var($wpdb->prepare(
            "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_name LIKE %s LIMIT 1",
            '%' . $wpdb->esc_like($clean_slug) . '%'
        ));
    }

    return $cache[$clean_slug];
}

function axis_icon($slug, $custom_class = '')
{
    $attachement_id = axis_media_id($slug);

    if (!empty($attachement_id)) {



        $mime_type = get_post_mime_type($attachement_id);



        if ($mime_type === 'image/svg+xml') {

            $file_path = get_attached_file($attachement_id);



            if ($file_path && file_exists($file_path)) {

                return '<span class="' . esc_attr(trim('axis-svg-icon ' . $custom_class)) . '">' . axis_svg_viewbox(file_get_contents($file_path)) . '</span>';
            }
        }



        return wp_get_attachment_image($attachement_id, 'full', false, array(

            'class' => sanitize_html_class($custom_class)

        ));
    }



    return '<!-- Icon/Image Not Found! -->';
};

/////////////////////////////////////////////////////////////////////////

// Identify Post Taxonomies for Custom Post Type pages (News and Projects) //

function axis_get_post_terms_html($taxonomy = '', $class = '')
{
    $post_id = get_the_ID();

    if (!$taxonomy) {
        $post_type = get_post_type($post_id);

        if (!$post_type) {
            return '';
        }

        $exclude = array('language', 'post_translations', 'term_language', 'term_translations', 'post_format');
        $valid_taxonomies = array_diff(get_object_taxonomies($post_type), $exclude);

        if (empty($valid_taxonomies)) {
            return '';
        }

        $taxonomy = in_array('category', $valid_taxonomies, true) ? 'category' : reset($valid_taxonomies);
    }

    $terms = get_the_terms($post_id, $taxonomy);

    if (empty($terms) || is_wp_error($terms)) {
        return '';
    }

    usort($terms, function ($first, $second) {
        return ((int) $first->parent !== 0) - ((int) $second->parent !== 0);
    });

    $html = '';

    foreach ($terms as $term) {
        $link = get_term_link($term);

        if (is_wp_error($link)) {
            continue;
        }

        $html .= '<a href="' . esc_url($link) . '"' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' rel="tag">' . esc_html($term->name) . '</a>';
    }

    return $html;
}

function axis_post_categories($taxonomy = '', $class = '')
{
    echo axis_get_post_terms_html($taxonomy, $class);
}

function axis_short_title($post = null, $length = 60)
{
    $title = trim(wp_strip_all_tags(html_entity_decode(get_the_title($post), ENT_QUOTES, 'UTF-8')));
    $length = (int) apply_filters('axis_short_title_length', $length, $post);

    if ($length < 1 || mb_strlen($title, 'UTF-8') <= $length) {
        return $title;
    }

    $cut = mb_substr($title, 0, $length, 'UTF-8');
    $next = mb_substr($title, $length, 1, 'UTF-8');

    if (!preg_match('/^\s$/u', $next)) {
        $word_cut = preg_replace('/\s+\S*$/u', '', $cut);
        if (mb_strlen($word_cut, 'UTF-8') >= $length * 0.6) {
            $cut = $word_cut;
        }
    }

    $cut = preg_replace('/[\s.,;:!?·\-–—\/&(\[«"\']+$/u', '', $cut);

    return $cut . '…';
}

function axis_the_short_title($post = null, $length = 60)
{
    echo esc_html(axis_short_title($post, $length));
}

/////////////////////////////////////////////////////////////////////////



// Contact Form Selections //

function axis_contact_options()
{
    return array(
        'services' => array(
            'name'  => 'contact_units',
            'label' => __('Which units do you need?', 'axis-theme'),
            'items' => array(
                'cleanrooms' => __('Cleanrooms', 'axis-theme'),
                'healthcare-units' => __('Healthcare Units', 'axis-theme'),
                'pharma-cannabis' => __('Pharma Cannabis', 'axis-theme'),
                'intensive-care-units' => __('Intensive Care Units', 'axis-theme'),
                'in-vitro-fertilization' => __('In-Vitro Fertilization', 'axis-theme'),
            ),
        ),
        'products' => array(
            'name'  => 'contact_products',
            'label' => __('Which products do you need?', 'axis-theme'),
            'items' => array(
                'or-digitalization' => __('OR Digitalization', 'axis-theme'),
                'surgical-lights' => __('Surgical Lights', 'axis-theme'),
                'surgical-tables' => __('Surgical Tables', 'axis-theme'),
                'multiclot' => __('Hemostasis', 'axis-theme'),
                'anesthesia' => __('Anesthesia', 'axis-theme'),
                'icu-pendants' => __('ICU Pendants', 'axis-theme'),
                'robotic-pharmacy' => __('Robotic Pharmacy', 'axis-theme'),
                'chemomaker' => __('Oncology Drug Compounding', 'axis-theme'),
            ),
        ),
    );
}

// Custom Multiple Checkboxes for Contact Form //
function axis_contact_selection($group)
{
    $options = axis_contact_options();

    if (empty($options[$group])) {
        return;
    }

    $option = $options[$group];
    ?>
    <fieldset class="selection-group selection-<?php echo esc_attr($group); ?>">
        <legend class="selection-label">
            <?php echo esc_html($option['label']); ?>
            <span class="selection-optional"><?php _e('Optional', 'axis-theme'); ?></span>
        </legend>
        <div class="selection-pills">
            <?php foreach ($option['items'] as $key => $item) : ?>
                <label class="selection-pill">
                    <input type="checkbox" name="<?php echo esc_attr($option['name']); ?>[]" value="<?php echo esc_attr($key); ?>">
                    <span><?php echo esc_html($item); ?></span>
                </label>
            <?php endforeach; ?>
        </div>
    </fieldset>
    <?php
}

// Rendering Custom Checkboxes for Contact Form //
function axis_contact_posted_selection($group)
{
    $options = axis_contact_options();

    if (empty($options[$group])) {
        return array();
    }

    $option = $options[$group];
    $posted = isset($_POST[$option['name']]) ? array_map('sanitize_key', (array) wp_unslash($_POST[$option['name']])) : array();

    return array_values(array_intersect_key($option['items'], array_flip($posted)));
}

/////////////////////////////////////////////////////////////////////////

// Creating CPTs for Contact Form and Careers Form (Admin Only Viewing) //

function axis_register_forms_cpt()
{



    register_post_type('application', array(



        'labels' => array(

            'name' => 'Applications',

            'singular_name' => 'application'

        ),



        'public' => false,

        'show_ui' => true,

        'menu_icon' => 'dashicons-id',

        'supports' => array('title', 'editor')



    ));



    register_post_type('contact', array(



        'labels' => array(

            'name' => 'Contact Messages',

            'singular_name' => 'Contact Message'

        ),



        'public' => false,

        'show_ui' => true,

        'menu_icon' => 'dashicons-email-alt',

        'supports' => array('title', 'editor')



    ));
}

add_action('init', 'axis_register_forms_cpt');



// Handle Careers Form Submission //

function axis_careers_form_sub()
{



    if (!isset($_POST['axis_career_nonce']) || !wp_verify_nonce($_POST['axis_career_nonce'], 'submit_career_form')) {
        wp_die('Security Check failed!');
    }



    $fullName = sanitize_text_field($_POST['applicant_full_name']);

    $email = sanitize_email($_POST['applicant_email']);

    $phone = sanitize_text_field($_POST['applicant_phone']);

    $profession = sanitize_text_field($_POST['applicant_profession']);



    $post_id = wp_insert_post(array(



        'post_title' => 'Application: ' . $fullName,

        'post_type' => 'application',

        'post_status' => 'publish'



    ));



    if ($post_id) {



        update_post_meta($post_id, '_applicant_full_name', $fullName);

        update_post_meta($post_id, '_applicant_email', $email);

        update_post_meta($post_id, '_applicant_phone', $phone);

        update_post_meta($post_id, '_applicant_profession', $profession);



        if (!empty($_FILES['applicant_cv']['name'])) {



            require_once(ABSPATH . 'wp-admin/includes/file.php');

            $movefile = wp_handle_upload($_FILES['applicant_cv'], array('test_form' => false));



            if ($movefile && !isset($movefile['error'])) {



                update_post_meta($post_id, '_applicant_cv_url', $movefile['url']);
            }
        }



        wp_redirect(add_query_arg('success', '1', wp_get_referer()));

        exit;
    }
}

add_action('admin_post_submit_career_form', 'axis_careers_form_sub');

add_action('admin_post_nopriv_submit_career_form', 'axis_careers_form_sub');



// Handle Contact Form Submissions //

function axis_contact_form_sub()
{



    if (!isset($_POST['axis_contact_nonce']) || !wp_verify_nonce($_POST['axis_contact_nonce'], 'submit_contact_form')) wp_die('Security Check failed!');



    $full_name = sanitize_text_field($_POST['contact_full_name']);
    $profession = sanitize_text_field($_POST['contact_profession']);

    $company = sanitize_text_field($_POST['contact_company']);

    $phone = sanitize_text_field($_POST['contact_phone']);
    $email = sanitize_email($_POST['contact_email']);

    $message = sanitize_textarea_field($_POST['contact_message']);
    $units = axis_contact_posted_selection('services');
    $products = axis_contact_posted_selection('products');

    $referer = remove_query_arg(array('success', 'error'), wp_get_referer() ? wp_get_referer() : home_url('/'));

    if (empty($full_name) || empty($phone) || empty($email) || !is_email($email)) {
        wp_safe_redirect(add_query_arg('error', 'contact', $referer));
        exit;
    }



    $post_id = wp_insert_post(array(



        'post_title' => 'Message: ' . $full_name,

        'post_type' => 'contact',

        'post_status' => 'publish'



    ));



    if ($post_id) {



        update_post_meta($post_id, '_contact_full_name', $full_name);

        update_post_meta($post_id, '_contact_profession', $profession);

        update_post_meta($post_id, '_contact_phone', $phone);

        update_post_meta($post_id, '_contact_company', $company);

        update_post_meta($post_id, '_contact_email', $email);

        update_post_meta($post_id, '_contact_message', $message);

        update_post_meta($post_id, '_contact_units', $units);
        update_post_meta($post_id, '_contact_products', $products);



        wp_redirect(add_query_arg('success', 'contact', wp_get_referer()));

        exit;
    }
}

add_action('admin_post_submit_contact_form', 'axis_contact_form_sub');

add_action('admin_post_nopriv_submit_contact_form', 'axis_contact_form_sub');



// Admin Dashboard Meta Boxes for Forms //

function axis_form_meta_boxes()
{



    add_meta_box('application-details', 'Application Details', 'axis_render_application_meta', 'application', 'normal', 'high');

    add_meta_box('contact-details', 'Sender Details', 'axis_render_contact_meta', 'contact', 'normal', 'high');
}

add_action('add_meta_boxes', 'axis_form_meta_boxes');



// Render Careers Form Inputs //

function axis_render_application_meta($post)
{


    $fullName = str_replace('Application: ', '', get_the_title($post->ID));

    $email = get_post_meta($post->ID, '_applicant_email', true);

    $phone = get_post_meta($post->ID, '_applicant_phone', true);

    $profession = get_post_meta($post->ID, '_applicant_profession', true);

    $upload_cv = get_post_meta($post->ID, '_applicant_cv_url', true);



?>



    <div style="padding: 12px; font-size: 14px; line-height: 1.6;">

        <p><strong>Full Name: </strong><?php echo esc_html($fullName); ?></p>

        <p><strong>Email: </strong><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email) ?></a></p>

        <p><strong>Phone: </strong><a href="tel:<?php echo esc_attr($phone); ?>"><?php echo esc_html($phone); ?></a></p>

        <p><strong>Profession: </strong><?php echo esc_html($profession) ?></p>

    </div>



    <?php

    if ($upload_cv) {

        echo '<p>CV: <a href="' . esc_url($upload_cv) . '" target="_blank">View / Download CV</a></p>';
    } else {

        echo '<p>No CV uploaded</p>';
    }
}



// Render Contact Form Inputs //

function axis_render_contact_meta($post)
{



    $full_name = get_post_meta($post->ID, '_contact_full_name', true);

    $company = get_post_meta($post->ID, '_contact_company', true);

    $profession = get_post_meta($post->ID, '_contact_profession', true);

    $phone = get_post_meta($post->ID, '_contact_phone', true);

    $email = get_post_meta($post->ID, '_contact_email', true);

    $units = get_post_meta($post->ID, '_contact_units', true);
    $products = get_post_meta($post->ID, '_contact_products', true);

    $message = get_post_meta($post->ID, '_contact_message', true);



    ?>



    <div style="padding: 12px; font-size: 14px; line-height: 1.6;">

        <p><strong>Full Name: </strong><?php echo esc_html($full_name); ?></p>

        <p><strong>Profession: </strong><?php echo esc_html($profession); ?></p>

        <p><strong>Company Name: </strong><?php echo esc_html($company); ?></p>

        <p><strong>Email Address: </strong><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></p>

        <p><strong>Phone Number: </strong><?php echo esc_html($phone); ?></p>

        <p><strong>Units: </strong><?php echo esc_html(!empty($units) && is_array($units) ? implode(', ', $units) : '-'); ?></p>

        <p><strong>Products: </strong><?php echo esc_html(!empty($products) && is_array($products) ? implode(', ', $products) : '-'); ?></p>

        <p><strong>Message: </strong><?php echo esc_html($message); ?></p>

    </div>



<?php



}



// Application Submission Email Alert using AJAX //
function handle_career_form_submission()
{

    if (!isset($_POST['axis_career_nonce']) || !wp_verify_nonce($_POST['axis_career_nonce'], 'submit_career_form')) {
        wp_send_json_error('Security check failed!');
    }

    $full_name = isset($_POST['applicant_full_name']) ? sanitize_text_field($_POST['applicant_full_name']) : '';
    $email = isset($_POST['applicant_email']) ? sanitize_email($_POST['applicant_email']) : '';
    $phone = isset($_POST['applicant_phone']) ? sanitize_text_field($_POST['applicant_phone']) : '';
    $profession = isset($_POST['applicant_profession']) ? sanitize_text_field($_POST['applicant_profession']) : '';

    if (empty($full_name) || empty($profession) || empty($email) || !is_email($email)) {
        wp_send_json_error(__('Please fill in all required fields!', 'axis-theme'));
    }

    $attachments = array();
    $file_url = 'No files uploaded!';

    if (!empty($_FILES['applicant_cv']['name'])) {

        require_once(ABSPATH . 'wp-admin/includes/file.php');

        $uploaded_file = $_FILES['applicant_cv'];
        $upload_overrides = array('test_form' => false);
        $movefile = wp_handle_upload($uploaded_file, $upload_overrides);

        if ($movefile && !isset($movefile['error'])) {

            $file_path = $movefile['file'];
            $file_url = $movefile['url'];
            $attachments = array($file_path);
        } else {

            wp_send_json_error('Error uploading the CV: ' . $movefile['error']);
        }
    } else {

        wp_send_json_error('Please upload a CV!');
    }

    $post_id = wp_insert_post(array(
        'post_type' => 'application',
        'post_title' => $full_name,
        'post_status' => 'publish'
    ));

    if ($post_id) {

        update_post_meta($post_id, '_applicant_full_name', $full_name);
        update_post_meta($post_id, '_applicant_email', $email);
        update_post_meta($post_id, '_applicant_phone', $phone);
        update_post_meta($post_id, '_applicant_profession', $profession);
        update_post_meta($post_id, '_applicant_cv', $file_url);
    }

    $to = 'info@axismedical.gr';
    $subject = 'New Career Application: ' . $full_name;

    $message = "Full Name: " . $full_name . "\n";
    $message .= "Email Address: " . $email . "\n";
    $message .= "Phone Number: " . $phone . "\n";
    $message .= "Profession: " . $profession . "\n";
    $message .= "CV Attachment: " . $file_url . "\n";

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $full_name . ' <' . $email . '>'
    );

    $sent = wp_mail($to, $subject, $message, $headers, $attachments);

    if (!$sent) {

        error_log('wp_mail failed to send career application for ' . $email);
        wp_send_json_error('Application saved, but email notification failed!');
    }

    wp_send_json_success('Your application has been submitted successfully!');
}
add_action('wp_ajax_submit_career_form', 'handle_career_form_submission');
add_action('wp_ajax_nopriv_submit_career_form', 'handle_career_form_submission');
/////////////////////////////////////////////////////////////////////////

// Contact Sumbission Email Alert //
function handle_contact_form_submission()
{

    if (!isset($_POST['axis_contact_nonce']) || !wp_verify_nonce($_POST['axis_contact_nonce'], 'submit_contact_form')) {
        wp_send_json_error('Security Check Failed!');
    }

    $full_name = isset($_POST['contact_full_name']) ? sanitize_text_field($_POST['contact_full_name']) : '';
    $profession = isset($_POST['contact_profession']) ? sanitize_text_field($_POST['contact_profession']) : '';
    $company = isset($_POST['contact_company']) ? sanitize_text_field($_POST['contact_company']) : '';
    $phone = isset($_POST['contact_phone']) ? sanitize_text_field($_POST['contact_phone']) : '';
    $email = isset($_POST['contact_email']) ? sanitize_email($_POST['contact_email']) : '';
    $message_txt = isset($_POST['contact_message']) ? sanitize_textarea_field($_POST['contact_message']) : '';
    $units = axis_contact_posted_selection('services');
    $products = axis_contact_posted_selection('products');

    if (empty($full_name) || empty($email) || !is_email($email) || empty($phone)) {
        wp_send_json_error('Please fill in all required fields!');
    }

    $post_id = wp_insert_post(array(
        'post_type' => 'contact',
        'post_title' => $full_name . ' Message',
        'post_status' => 'publish'
    ));

    if ($post_id) {

        update_post_meta($post_id, '_contact_full_name', $full_name);
        update_post_meta($post_id, '_contact_profession', $profession);
        update_post_meta($post_id, '_contact_company', $company);
        update_post_meta($post_id, '_contact_phone', $phone);
        update_post_meta($post_id, '_contact_email', $email);
        update_post_meta($post_id, '_contact_message', $message_txt);
        update_post_meta($post_id, '_contact_units', $units);
        update_post_meta($post_id, '_contact_products', $products);

    }

    $to = 'info@axismedical.gr';
    $subject_email = 'New Contact Message from: ' . $full_name; 

    $message = "Full Name: " . $full_name . "\n";
    $message .= "Profession: " . (($profession) ? $profession : 'No Profession Provided!') . "\n";
    $message .= "Company: " . (($company) ? $company : 'No Company Provided!') . "\n";
    $message .= "Email Address: " . $email . "\n";
    $message .= "Phone Number: " . $phone . "\n";
    $message .= "Units: " . (($units) ? implode(', ', $units) : 'No Units Provided') . "\n";
    $message .= "Products: " . (($products) ? implode(', ', $products) : 'No Products Provided!') . "\n";
    $message .= "Message: " . $message_txt . "\n";

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $full_name . ' <' . $email . '>'
    );

    $sent = wp_mail($to, $subject_email, $message, $headers);

    if (!$sent) {

        error_log('wp_mail failed to send contact message for ' . $email);
        wp_send_json_error('Contact Message saved, but email verification failed!');
    }

    wp_send_json_success('Your contact message has been submitted successfully!');
}
add_action('wp_ajax_submit_contact_form', 'handle_contact_form_submission');
add_action('wp_ajax_nopriv_submit_contact_form', 'handle_contact_form_submission');
/////////////////////////////////////////////////////////////////////////

// OR Contact Form Submission //
function handle_or_contact_form_submission()
{

    check_ajax_referer('or_contact_nonce', 'security');

    $full_name = isset($_POST['or_full_name']) ? sanitize_text_field($_POST['or_full_name']) : '';
    $or_subject = isset($_POST['or_subject']) ? sanitize_text_field($_POST['or_subject']) : '';
    $company = isset($_POST['or_company']) ? sanitize_text_field($_POST['or_company']) : '';
    $email = isset($_POST['or_email']) ? sanitize_email($_POST['or_email']) : '';
    $phone = isset($_POST['or_phone']) ? sanitize_text_field($_POST['or_phone']) : '';
    $txt = isset($_POST['or_message']) ? sanitize_textarea_field($_POST['or_message']) : '';

    $systems_map = array(
        'walls' => 'VAELMA Modular Walls System',
        'ceiling' => 'Ceiling',
        'floor' => 'Floor System',
        'doors' => 'Hermetic Doors',
        'lights' => 'Surgical Lights',
        'recessed' => 'Recessed LED Lighting',
        'laminar' => 'Laminar Flow System',
        'gases' => 'Medical Gases',
        'control' => 'Control Panel',
        'integration' => 'Integration System',
        'scrub' => 'Scrub Units'
    );

    $posted = isset($_POST['systems']) && is_array($_POST['systems']) ? array_map('sanitize_key', wp_unslash($_POST['systems'])) : array();
    $selected = array();
    foreach ($systems_map as $id => $label) {
        if (in_array($id, $posted, true)) {
            $selected[] = $label;
        }
    }
    $systems_text = $selected ? implode(', ', $selected) : 'None Selected';

    if (empty($full_name) || empty($or_subject) || empty($email) || empty($phone) || !is_email($email)) {
        wp_send_json_error('Please fill in all required fields!');
    }

    $to = 'info@axismedical.gr';
    $subject = 'OR Contact Message from: ' . $full_name;

    $message = "Full Name: " . $full_name . "\n";
    $message .= "Interested in these systems: " . $systems_text . "\n";
    $message .= "Subject Plan: " . $or_subject . "\n";
    $message .= "Company / Hospital: " . $company . "\n";
    $message .= "Email Address: " . $email . "\n";
    $message .= "Phone Number: " . $phone . "\n";
    $message .= "Message: " . $txt . "\n";

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $full_name . ' <' . $email . '>'
    );

    $sent = wp_mail($to, $subject, $message, $headers);

    if (!$sent) {
        wp_send_json_error('Message saved, but email verification failed!');
    }

    wp_send_json_success('Your message has been submitted successfully!');
}
add_action('wp_ajax_submit_or_contact_form', 'handle_or_contact_form_submission');
add_action('wp_ajax_nopriv_submit_or_contact_form', 'handle_or_contact_form_submission');
/////////////////////////////////////////////////////////////////////////

// Creating CPT for Team Members //

function axis_register_team_cpt()
{



    register_post_type('team_member', array(



        'labels' => array(

            'name' => 'Team Members',

            'singlular_name' => 'Team Member',

            'add_new_item' => 'Add New Team Member',

            'edit_item' => 'Edit Team Member'

        ),



        'public' => true,

        'has_archive' => false,

        'menu_icon' => 'dashicons-groups',

        'supports' => array('title', 'thumbnail', 'page-attributes'),



    ));
}

add_action('init', 'axis_register_team_cpt');



// Add Meta Boxes for Profession and Studies //

function axis_team_meta_boxes()
{

    add_meta_box('team_details', 'Team Member Details', 'axis_team_meta_box_html', 'team_member', 'normal', 'default');
}

add_action('add_meta_boxes', 'axis_team_meta_boxes');



// HTML for Team Member Meta Boxes //

function axis_team_meta_box_html($post)
{



    $profession = get_post_meta($post->ID, '_team_profession', true);

    $studies = get_post_meta($post->ID, '_team_studies', true);



    wp_nonce_field('save_team_data', 'team_meta_nonce') ?>



    <p>

        <label for="team_profession"><strong>Profession</strong></label>

        <input type="text" id="team_profession" name="team_profession" value="<?php echo esc_attr($profession); ?>"
            style="width: 100%; margin-top: 5px;">

    </p>



    <p>

        <label for="team_studies">Studies</label>

        <input type="text" id="team_studies" name="team_studies" value="<?php echo esc_attr($studies); ?>"
            style="width: 100%; margin-top: 5px;">

    </p>



<?php



}



// Render Team Member Meta Boxes //

function axis_team_save_meta($post_id)
{



    if (!isset($_POST['team_meta_nonce']) || !wp_verify_nonce($_POST['team_meta_nonce'], 'save_team_data')) return;

    if (defined('DOING_AUTOSAVE') && 'DOING_AUTOSAVE') return;

    if (!current_user_can('edit_post', $post_id)) return;



    if (isset($_POST['team_profession'])) {

        update_post_meta($post_id, '_team_profession', sanitize_text_field($_POST['team_profession']));
    }



    if (isset($_POST['team_studies'])) {

        update_post_meta($post_id, '_team_studies', sanitize_text_field($_POST['team_studies']));
    }
}

add_action('save_post_team_member', 'axis_team_save_meta');



// Team Member Shortcode //

function axis_team_shortcode()
{



    $query = new WP_Query(array(



        'post_type' => 'team_member',

        'posts_per_page' => -1,

        'orderby' => 'menu_order',

        'order' => 'ASC'



    ));



    if (!$query->have_posts()) {

        return '<p>No team members found!</p>';
    }



    ob_start(); ?>



        <div class="team-grid">



            <?php while ($query->have_posts()) : $query->the_post();



                $profession = get_post_meta(get_the_ID(), '_team_profession', true);

                $studies = get_post_meta(get_the_ID(), '_team_studies', true);

            ?>



            <div class="team-card">



                        <div class="team-image">

                            <?php if (has_post_thumbnail()) : ?>

                                <?php the_post_thumbnail(); ?>

                            <?php else : ?>

                                <?php echo axis_icon('empty-member'); ?>

                            <?php endif; ?>

                        </div>



                        <div class="team-name">

                            <?php the_title(); ?>

                        </div>



                        <div class="team-profession">

                            <?php echo esc_html($profession); ?>

                        </div>



                        <div class="team-studies">

                            <?php echo esc_html($studies); ?>

                        </div>



                    </div>    


            <?php endwhile; ?>



                            </div>


<?php wp_reset_postdata();
    return ob_get_clean();
}

add_shortcode('axis_team_cards', 'axis_team_shortcode');

/////////////////////////////////////////////////////////////////////////



// Custom Pagination //

function axis_custom_pagination($custom_query = null)
{
    global $wp_query;

    $query       = $custom_query ? $custom_query : $wp_query;
    $total_pages = $query ? (int) $query->max_num_pages : 0;

    if ($total_pages <= 1) {
        return;
    }

    $paged = max(1, (int) (get_query_var('paged') ? get_query_var('paged') : get_query_var('page')));
    $big   = 999999999;

    $page_links = paginate_links(array(
        'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
        'format'    => '?paged=%#%',
        'current'   => $paged,
        'total'     => $total_pages,
        'prev_next' => false,
        'type'      => 'array',
        'mid_size'  => 1,
        'end_size'  => 1,
    ));
    ?>

    <nav class="custom-pagination" aria-label="<?php esc_attr_e('Pagination', 'axis-theme'); ?>">

        <?php if ($paged > 1) : ?>
            <a href="<?php echo esc_url(get_pagenum_link($paged - 1)); ?>" class="pagination-button prev-arrow" aria-label="<?php esc_attr_e('Previous page', 'axis-theme'); ?>"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" aria-hidden="true" focusable="false"><path d="M19 12H5M11 6l-6 6 6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        <?php else : ?>
            <span class="pagination-button prev-arrow is-disabled" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" aria-hidden="true" focusable="false"><path d="M19 12H5M11 6l-6 6 6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
        <?php endif; ?>

        <div class="pagination-links">
            <?php foreach ((array) $page_links as $link) : ?>
                <?php if (strpos($link, 'current') !== false) : ?>
                    <span class="num-link num-active" aria-current="page"><?php echo esc_html(wp_strip_all_tags($link)); ?></span>
                <?php elseif (strpos($link, 'dots') !== false) : ?>
                    <span class="num-link num-dots">&hellip;</span>
                <?php else : ?>
                    <?php echo str_replace('page-numbers', 'num-link', $link); ?>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <?php if ($paged < $total_pages) : ?>
            <a href="<?php echo esc_url(get_pagenum_link($paged + 1)); ?>" class="pagination-button next-arrow" aria-label="<?php esc_attr_e('Next page', 'axis-theme'); ?>"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        <?php else : ?>
            <span class="pagination-button next-arrow is-disabled" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
        <?php endif; ?>

    </nav>

    <?php
}

/////////////////////////////////////////////////////////////////////////



// AJAX Demo Request Submission //

function demo_request_submission()
{



    check_ajax_referer('demo_request_nonce', 'security');



    $name = isset($_POST['name']) ? sanitize_text_field($_POST['name']) : '';

    $email = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';

    $phone = isset($_POST['phone']) ? sanitize_text_field($_POST['phone']) : '';

    $company = isset($_POST['company']) ? sanitize_text_field($_POST['company']) : '';

    $product = isset($_POST['product_name']) ? sanitize_text_field($_POST['product_name']) : 'MultiClot';

    $message_text = isset($_POST['message_text']) ? sanitize_text_field($_POST['message_text']) : '';



    if (empty($name) || empty($email)) {

        wp_send_json_error('Please fill in all required fields.');
    }



    if (!is_email($email)) {

        wp_send_json_error('Please enter a valid email address');
    }



    $to = 'info@axismedical.gr';

    $subject = 'New Demo Request [' . $product . ']: ' . $name;

    $message = "You have received a new demo request:\n\n";

    $message .= "Product: " . $product . "\n";

    $message .= "Name: " . $name . "\n";

    $message .= "Email: " . $email . "\n";

    $message .= "Phone: " . ($phone ? $phone : 'Not Provided') . "\n";

    $message .= "Company: " . ($company ? $company : 'Not Provided') . "\n";

    $message .= "Message: " . ($message_text ? $message_text : 'Not Provided') . "\n";



    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'From: Axis Medical <info@axismedical.gr>',
        'Reply-To: ' . $name . ' <' . $email . '>'
    );



    $sent = wp_mail($to, $subject, $message, $headers);



    if ($sent) {

        wp_send_json_success('Thank you! Your request was submitted successfully!');
    } else {

        wp_send_json_error('Server email delivery failed! Please try again later.');
    }
}

add_action('wp_ajax_submit_demo_request', 'demo_request_submission');

add_action('wp_ajax_nopriv_submit_demo_request', 'demo_request_submission');

/////////////////////////////////////////////////////////////////////////



// Multilingual Website //

function axis_load_theme_textdomain()
{

    load_theme_textdomain('axis-theme', get_template_directory() . '/languages');
}

add_action('after_setup_theme', 'axis_load_theme_textdomain');



// Language Switcher Template //
function axis_language_switcher()
{

    $languages = apply_filters('wpml_active_languages', NULL, array(
        'skip_missing' => 0,
        'orderby'      => 'code'
    ));

    if (!empty($languages)) : ?>

        <div class="floating-lang">

            <div class="lang-card">

                <?php foreach ($languages as $lang) :

                    $code = ($lang['language_code'] === 'el') ? 'GR' : strtoupper($lang['language_code']);
                    $active_class = $lang['active'] ? 'lang-active' : '';

                ?>

                    <a href="<?php echo esc_url($lang['url']); ?>" class="lang-item <?php echo esc_attr($active_class); ?>">
                        <img src="<?php echo esc_url($lang['country_flag_url']); ?>" alt="<?php echo esc_attr($code); ?>"
                            class="lang-flag">
                        <span class="lang-code"><?php echo esc_html($code); ?></span>
                    </a>

                <?php endforeach; ?>

            </div>

        </div>

<?php endif;
}
add_action('wp_footer', 'axis_language_switcher');
/////////////////////////////////////////////////////////////////////////

// Services Template Functions //
if (!function_exists('axis_get_services')) {

    function axis_get_services() {

        static $services = null;

        if (null !== $services) {
            return $services;
        }

        $services = array();
        $file = get_theme_file_path('data/data-service.json');

        if (!is_readable($file)) {
            return $services;
        }

        $data = json_decode(file_get_contents($file), true);

        if (!is_array($data)) {
            return $services;
        }

        foreach ($data as $key => $entry) {
            $lang = axis_lang();
            $content = (!empty($entry[$lang]) && is_array($entry[$lang])) ? $entry[$lang] : ($entry['en'] ?? null);

            if (empty($content) || !is_array($content)) {
                continue;
            }

            $service = wp_parse_args($content, array(
                'id'       => $key,
                'image'    => '',
                'title'    => '',
                'summary'  => '',
                'text'     => '',
                'list'     => array(),
                'link'     => '',
                'redirect' => ''
            ));

            $service['key'] = $key;
            $service['summary'] = '' !== $service['summary'] ? $service['summary'] : $service['text'];
            $service['projects_url'] = '' !== $service['link'] ? $service['link'] : axis_service_project_url($key);

            $services[$key] = $service;

        }

        return $services;
    }

}

if (!function_exists('axis_service_project_url')) {

    function axis_service_project_url($slug) {

        $link = get_term_link($slug, 'project_category');

        if (!is_wp_error($link)) {
            return $link;
        }

        $archive = get_post_type_archive_link('project');

        return $archive ? $archive : axis_home_url();

    }

}