<?php

require_once get_theme_file_path('inc/whx-map.php');

function axis_whx_config() {

    return array(
        'stand' => 'S19 G119',
        'dates' => __('25 - 28 January 2027', 'axis-theme'),
        'venue' => __('Dubai, UAE', 'axis-theme'),
        'end' => '2027-01-28',
        'templates' => array(
            'healthcare-constructions/hc-homepage.php',
            'operating-rooms/or-homepage.php',
        )
    );

}

function axis_whx_is_active() {

    if (is_admin() || !is_singular('page')) {
        return false;
    }

    $config = axis_whx_config();

    if (current_time('Y-m-d') > $config['end']) {
        return false;
    }

    return in_array(get_page_template_slug(), $config['templates'], true);

}

function axis_whx_enqueue() {

    if (!axis_whx_is_active()) {
        return;
    }

    wp_enqueue_style('axis-whx-popup', get_template_directory_uri() . '/css/whx-styles.css', array('axis-custom-style'), axis_asset_version('css/whx-styles.css'), 'all');
    wp_enqueue_script('axis-whx-popup', get_template_directory_uri() . '/js/whx-script.js', array(), axis_asset_version('js/whx-script.js'), true);

}
add_action('wp_enqueue_scripts', 'axis_whx_enqueue', 20);

function axis_whx_render() {

    if (!axis_whx_is_active()) {
        return ;
    }

    $config = axis_whx_config();
    $image_id = axis_media_id('whx-2027-image');
    $banner_id = axis_media_id('whx-2027-banner');
    $image = $image_id ? wp_get_attachment_image($image_id, 'full', false, array(
        'alt' => __('AXIS Medical at WHX Dubai 2027', 'axis-theme'),
        'sizes' => '(max-width: 900px) 560px 584px',
        'loading' => 'eager',
        'fetchpriority' => 'low',
        'decoding' => 'async'
    )) : '';

    ?>

    <div id="whxPopup" class="whx-popup" role="dialog" aria-model="true" aria-labelledby="whxTitle" aria-describedby="whxText" hidden>

        <div class="whx-overlay"></div>

        <div class="whx-card" tabindex="-1">

            <div class="whx-map" aria-hidden="true">
                <?php echo axis_whx_map(); ?>
                <div class="whx-pin">
                    <span class="whx-pin-ping"></span>
                    <svg class="whx-pin-mark" viewBox="0 0 24 32" focusable="false">
                        <path d="M12 31C12 31 22 19.6 22 11.5C22 5.7 17.5 1 12 1C6.5 1 2 5.7 2 11.5C2 19.6 12 31 12 31Z" />
                        <circle cx="12" cy="11.5" r="4" />
                    </svg>
                    <span class="whx-pin-label"><?php _e('Dubai, UAE', 'axis-theme'); ?></span>
                </div>
            </div>

            <div class="whx-content<?php echo $image ? '' : 'no-media'; ?>">

                <?php if ($image) : ?>
                    <div class="whx-media"><?php echo $image; ?></div>
                <?php endif; ?>

                <div class="whx-body">

                    <div class="whx-brand whx-reveal">
                        <div class="whx-logo"><?php echo axis_icon('logo-negative-300x147'); ?></div>
                        <span class="whx-brand-divider" aria-hidden="true"></span>
                        <div class="whx-banner">
                            <?php if ($banner_id) : ?>
                                <?php echo axis_icon('whx-2027-banner'); ?>
                            <?php else : ?>
                                <span class="whx-event-name">WHX Dubai 2027</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <h2 id="whxTitle" class="whx-title whx-reveal"><?php _e('Meet AXIS Medical at WHX Dubai 2027', 'axis-theme'); ?></h2>
                    <p id="whxText" class="whx-text whx-reveal"><?php _e('We are exhibiting at World Health Expo in Dubai. Visit our stand to meet the team and discover our healthcare construction, operating room and medical equipment solutions.', 'axis-theme'); ?></p>

                    <div class="whx-details whx-reveal">

                        <div class="whx-stand">
                            <span class="whx-stand-label"><?php _e('Stand', 'axis-theme'); ?></span>
                            <?php if ($config['stand']) : ?>
                                <span class="whx-stand-number"><?php echo esc_html($config['stand']); ?></span>
                            <?php else : ?>
                                <span class="whx-stand-number is-pending"><?php _e('To be announced', 'axis-theme'); ?></span>
                            <?php endif; ?>
                        </div>

                        <ul class="whx-info">
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                    <rect x="3.5" y="5" width="17" height="15.5" rx="2.5" />
                                    <path d="M3.5 10H20.5M8 3V7M16 3V7" />
                                </svg>
                                <span><?php echo esc_html($config['dates']); ?></span>
                            </li>
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                    <path d="M12 21.5C12 21.5 19 14.6 19 9.5C19 5.6 15.9 2.5 12 2.5C8.1 2.5 5 5.6 5 9.5C5 14.6 12 21.5 12 21.5Z" />
                                    <circle cx="12" cy="9.5" r="2.5" />
                                </svg>
                                <span><?php echo esc_html($config['venue']); ?></span>
                            </li>
                        </ul>

                    </div>

                </div>

            </div>

            <button type="button" class="whx-close" aria-label="<?php esc_attr_e('Close', 'axis-theme'); ?>" disabled>
                <svg class="whx-close-ring" viewBox="0 0 44 44" aria-hidden="true" focusable="false">
                    <circle class="whx-close-track" cx="22" cy="22" r="21" />
                    <circle class="whx-close-progress" cx="22" cy="22" r="21" pathLength="1" />
                </svg>
            </button>

        </div>

    </div>

    <?php

}
add_action('wp_footer', 'axis_whx_render', 5);

?>