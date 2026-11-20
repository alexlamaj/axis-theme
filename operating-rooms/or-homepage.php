<?php

/** 
 * Template Name: OR Homepage Page
*/

$brochure_url = 'https://axismedical.gr/wp-content/uploads/2026/10/Axis42x42_4ply-copy.pdf';

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


$paths = [
	'walls'       => 'services-products/#features-vaelma',
	'ceiling'     => 'services-products/#features-ceiling',
	'floor'       => 'services-products/#features-floor',
	'doors'       => 'services-products/#features-doors',
	'lights'      => 'services-products/#features-lights',
	'recessed'    => 'services-products/#features-led',
	'laminar'     => 'services-products/#features-laminar',
	'gases'       => 'services-products/#features-gases',
	'control'     => 'services-products/#features-control',
	'integration' => 'services-products/#features-integration',
	'scrub'       => 'services-products/#features-scrub',
];

$model_file = get_theme_file_path( 'assets/models/ot.glb' );
$model_url  = file_exists( $model_file ) ? get_theme_file_uri( 'assets/models/ot.glb' ) : '';

$systems = [
	[
		'id'      => 'walls',
		'label'   => __( 'VAELMA Modular Walls', 'axis-theme' ),
		'title'   => __( 'Hygienic walls that go up fast, sit perfectly flat and can be opened for service without demolition.', 'axis-theme' ),
		'summary' => __( 'Modularity, Individual access for maintenance', 'axis-theme' ),
	],
	[
		'id'      => 'ceiling',
		'label'   => __( 'Ceiling', 'axis-theme' ),
		'title'   => __( 'Metal ceilings with integrated lighting for operating rooms and cleanrooms. Gasketed panels limit air exchange with the ceiling void, while removable modules provide access for maintenance.', 'axis-theme' ),
		'summary' => __( 'Airtight Design', 'axis-theme' ),
	],
	[
		'id'      => 'floor',
		'label'   => __( 'Floor System', 'axis-theme' ),
		'title'   => __( 'Permanently conductive vinyl flooring for operating rooms, combining static control with durable, easy-to-clean surfaces. Welded joints and coved edges support hygiene and simplify daily maintenance.', 'axis-theme' ),
		'summary' => __( 'Conductivity, Conductive floor - Static control', 'axis-theme' ),
	],
	[
		'id'      => 'doors',
		'label'   => __( 'Hermetic Doors', 'axis-theme' ),
		'title'   => __( 'Automatic hermetic sliding doors for operating rooms and controlled environments. Seals on all four sides help maintain room pressure differentials, while flush surfaces allow easy cleaning.', 'axis-theme' ),
		'summary' => __( '4-Sided Seal, Supports room pressure control', 'axis-theme' ),
	],
	[
		'id'      => 'lights',
		'label'   => __( 'Surgical Lights', 'axis-theme' ),
		'title'   => __( 'Precision LED surgical lighting with adjustable intensity, field size, and colour temperature. Uniform illumination and high colour rendering support clear visibility, with intuitive controls for easy adjustment.', 'axis-theme' ),
		'summary' => __( 'Ra ≥96, High colour rendering', 'axis-theme' ),
	],
	[
		'id'      => 'recessed',
		'label'   => __( 'Recessed LED Lighting', 'axis-theme' ),
		'title'   => __( 'Integrated LED ceiling lighting for operating rooms and cleanrooms, with sealed construction and a choice of optics, colour temperatures, and controls to suit each space.', 'axis-theme' ),
		'summary' => __( 'IP65, Dust and water jet protection', 'axis-theme' ),
	],
	[
		'id'      => 'laminar',
		'label'   => __( 'Laminar Flow System', 'axis-theme' ),
		'short'   => __( 'Laminar Flow', 'axis-theme' ),
		'title'   => __( 'HEPA-filtered air delivered in a controlled downward flow over the operating zone. Ceiling systems combine high-efficiency filtration with a choice of diffuser surfaces, sized to suit the room layout and ventilation requirements.', 'axis-theme' ),
		'summary' => __( 'H14 HEPA turbulence-free airflow', 'axis-theme' ),
	],
	[
		'id'      => 'gases',
		'label'   => __( 'Medical Gases', 'axis-theme' ),
		'title'   => __( 'We supply and install medical gas pipelines, terminal outlets, and ceiling pendants, in accordance with applicable regulations and project specifications.', 'axis-theme' ),
		'summary' => __( 'Integrated Supply', 'axis-theme' ),
	],
	[
		'id'      => 'control',
		'label'   => __( 'Control Panel', 'axis-theme' ),
		'title'   => __( 'A wall-mounted touchscreen gives surgical teams one place to adjust room settings, check live readings, and view alarms.', 'axis-theme' ),
		'summary' => __( 'Room controls, live readings, and alarms', 'axis-theme' ),
	],
	[
		'id'      => 'integration',
		'label'   => __( 'Integration System', 'axis-theme' ),
		'title'   => __( 'One big screen for the theatre\'s video, images and patient systems, with PACS, KIS and RIS in reach and HL7 and DICOM behind it.', 'axis-theme' ),
		'summary' => __( '4K screen, with video and audio capture', 'axis-theme' ),
	],
	[
		'id'      => 'scrub',
		'label'   => __( 'Scrub Units', 'axis-theme' ),
		'title'   => __( 'Stainless steel stations for surgical hand and forearm washing. Deep basins help contain splashes, and smooth surfaces make cleaning easier.', 'axis-theme' ),
		'summary' => __( 'AISI 304 / 316 - SMS', 'axis-theme' ),
	],
];

foreach ( $systems as &$system ) {
	$system['href'] = axis_url( $paths[ $system['id'] ] );
}
unset( $system );

get_header('or');

?>

<!-- Hero Section -->
<section class="ot-hero" data-ot-hero aria-labelledby="ot-hero-title" style="margin-top: 100px;">
	<div class="ot-hero__wrap">

		<div class="ot-hero__top">
			<h1 id="ot-hero-title"><?php esc_html_e( 'Turn-key Operating Rooms', 'axis-theme' ); ?></h1>
			<p class="ot-hero__lead"><?php esc_html_e( 'One team to plan, build, equip, and commission your operating room.', 'axis-theme' ); ?></p>
		</div>

		<div class="stage"
			data-systems="<?php echo esc_attr( wp_json_encode( $systems ) ); ?>"
			data-more="<?php esc_attr_e( 'View More', 'axis-theme' ); ?>"
			data-model="<?php echo esc_url( $model_url ); ?>"
			data-model-alt="<?php esc_attr_e( 'Interactive 3D view of an operating theatre', 'axis-theme' ); ?>">

			<div class="stage__canvas">
				<svg class="ot" role="img" aria-label="<?php esc_attr_e( 'Drawing of an operating theatre with its eleven systems labelled', 'axis-theme' ); ?>" viewBox="0 0 1200 640"></svg>
				<div class="stage__labels"></div>
			</div>

			<div class="stage__foot">
				<div class="ot-hero__cta">
					<a class="btn btn--solid" href="<?php echo esc_url( get_post_type_archive_link( 'operating-room' ) ); ?>"><?php esc_html_e( 'View Our Projects', 'axis-theme' ); ?></a>
					<a class="btn" href="<?php echo esc_url( $brochure_url ); ?>"><?php esc_html_e( 'Download Brochure', 'axis-theme' ); ?></a>
				</div>
				<div class="stage__detail" aria-live="polite"></div>
			</div>

			<ul class="stage__list">
				<?php foreach ( $systems as $system ) : ?>
					<li><a class="tag" href="<?php echo esc_url( $system['href'] ); ?>"><?php echo esc_html( $system['short'] ?? $system['label'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>

	</div>
</section>

<!-- Intro Section -->
<section class="intro-section">

    <div class="intro-image" style="background-image: url('https://axismedical.gr/wp-content/uploads/2026/10/Refined-digital-operating-theatre-at-dusk.png');">
        <div class="image-overlay"></div>
        <div class="intro-img-heading"><?php _e('From first drawings to first surgery', 'axis-theme'); ?></div>
        <div class="intro-img-text"><?php _e('Three stages, one team, one point of responsibility', 'axis-theme'); ?></div>
    </div>

    <div class="intro-content">

        <div class="intro-item">
            <div class="intro-title"><?php _e('1    Plan', 'axis-theme'); ?></div>
            <div class="intro-text"><?php _e('We work with your surgical team to define the scope, budget, and layout, then develop the specifications and cost estimates.', 'axis-theme'); ?></div>
        </div>

        <div class="intro-stroke"></div>

        <div class="intro-item">
            <div class="intro-title"><?php _e('2    Build', 'axis-theme'); ?></div>
            <div class="intro-text"><?php _e('We manage all construction and infrastructure works, from installing our VAELMA modular walls to integrating building services and surgical equipment.', 'axis-theme'); ?></div>
        </div>

        <div class="intro-stroke"></div>

        <div class="intro-item">
            <div class="intro-title"><?php _e('3    Commission', 'axis-theme'); ?></div>
            <div class="intro-text"><?php _e('We test and commission the completed suite against project specifications, applicable standards, and sterility requirements. We support certification and hand over the room ready for use.', 'axis-theme'); ?></div>
        </div>

    </div>

</section>

<!-- Certifications & Countries Section -->
<section class="cc-section">

    <div class="cc-content">

        <div class="cc-heading"><?php _e('ISO Management Systems', 'axis-theme'); ?></div>

        <div class="certifications">

            <div class="circle">
                <div class="inner-circle">
                    <div class="cert-iso">ISO</div>
                    <div class="cert-number">9001</div>
                    <div class="cert-year">2015</div>
                </div>
            </div>

            <div class="circle">
                <div class="inner-circle">
                    <div class="cert-iso">ISO</div>
                    <div class="cert-number">13485</div>
                    <div class="cert-year">2016</div>
                </div>
            </div>

            <div class="circle">
                <div class="inner-circle">
                    <div class="cert-iso">ISO</div>
                    <div class="cert-number">14001</div>
                    <div class="cert-year">2015</div>
                </div>
            </div>

            <div class="circle">
                <div class="inner-circle">
                    <div class="cert-iso">ISO</div>
                    <div class="cert-number">45001</div>
                    <div class="cert-year">2018</div>
                </div>
            </div>

            <div class="circle">
                <div class="inner-circle">
                    <div class="cert-iso">ISO</div>
                    <div class="cert-number">37001</div>
                    <div class="cert-year">2016</div>
                </div>
            </div>

        </div>

    </div>

    <div class="cc-content">

        <div class="cc-heading"><?php _e('Projects in Greece and Abroad', 'axis-theme'); ?></div>

        <div class="countries">

            <div class="country"><?php _e('Germany', 'axis-theme'); ?></div>
            <div class="country"><?php _e('Libya', 'axis-theme'); ?></div>
            <div class="country"><?php _e('England', 'axis-theme'); ?></div>
            <div class="country"><?php _e('Norway', 'axis-theme'); ?></div>
            <div class="country"><?php _e('S. Arabia', 'axis-theme'); ?></div>
            <div class="country"><?php _e('Egypt', 'axis-theme'); ?></div>
            <div class="country"><?php _e('Russia', 'axis-theme'); ?></div>
            <div class="country"><?php _e('Indonesia', 'axis-theme'); ?></div>
            <div class="country"><?php _e('Skopje', 'axis-theme'); ?></div>
            <div class="country"><?php _e('Albania', 'axis-theme'); ?></div>

        </div>

    </div>

</section>

<!-- Selected Operating Room Projects -->
<section class="or-layout">

    <div class="or-page-header">
        <div class="or-subheading"><?php _e('New, operating theaters for public and private hospitals.', 'axis-theme'); ?></div>
        <div class="or-heading"><?php _e('Recent OR Projects', 'axis-theme'); ?></div>
    </div>

    <?php

    if (!function_exists('axis_render_tk_project_card')) :

        function axis_render_tk_project_card($post_id) {

            $client = get_post_meta($post_id, '_or_client', true) ?: 'Confidential';
            $bg_image = get_the_post_thumbnail_url($post_id, 'large');

            ?>

            <a href="<?php echo esc_url(get_the_permalink($post_id)); ?>" class="tk-project-card" style="background-image: url('<?php echo esc_url($bg_image); ?>');">
                <div class="tk-project-details">
                    <div class="tk-project-title"><?php echo esc_html(get_the_title($post_id)); ?></div>
                    <div class="tk-project-client"><?php echo esc_html($client); ?></div>
                </div>
            </a>

            <?php

        }
    
    endif;

    $latest = new WP_Query(array(
        'post_type' => 'operating-room',
        'posts_per_page' => 3,
        'orderby' => 'date',
        'order' => 'DESC',
        'no_rows_found' => true,
        'fields' => 'ids',
    ));
    
    $ids = $latest->posts;
    wp_reset_postdata();
    ?>

    <?php if ($ids) : ?>

        <div class="or-latest">

            <div class="latest-main">
                <?php axis_render_tk_project_card($ids[0]); ?>
            </div>

            <?php if (count($ids) > 1) : ?>
                <div class="latest-side">
                    <?php foreach (array_slice($ids, 1) as $id) : ?>
                        <?php axis_render_tk_project_card($id); ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        
        </div>

    <?php endif; ?>

</section>

<?php get_footer('or'); ?>