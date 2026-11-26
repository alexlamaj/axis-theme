<?php

/**
 * Template Name: Chemomaker Landing Page
 */

$specs = [
    [
        'spec-title' => __('Dimensions', 'axis-theme'),
        'spec-desc' => __('72 x 65 x 45 cm', 'axis-theme')
    ],
    [
        'spec-title' => __('Weight', 'axis-theme'),
        'spec-desc' => __('30kg', 'axis-theme')
    ],
    [
        'spec-title' => __('Batch', 'axis-theme'),
        'spec-desc' => __('12 Containers - 16 Drugs', 'axis-theme')
    ],
    [
        'spec-title' => __('Throughput', 'axis-theme'),
        'spec-desc' => __('Up to 30 per hour', 'axis-theme')
    ],
    [
        'spec-title' => __('Dosing Accuracy', 'axis-theme'),
        'spec-desc' => __('Up to 1%', 'axis-theme')
    ],
    [
        'spec-title' => __('Containers', 'axis-theme'),
        'spec-desc' => __('Vials up to 100ml', 'axis-theme')
    ],
    [
        'spec-title' => __('Identification', 'axis-theme'),
        'spec-desc' => __('Barcode + RFID', 'axis-theme')
    ],
    [
        'spec-title' => __('Software', 'axis-theme'),
        'spec-desc' => __('ChemoPlan - HL7', 'axis-theme')
    ]
];

$benefits = [
    [
        'icon' => 'chemomaker-icon-operator',
        'title' => __('Operator Safety', 'axis-theme'),
        'list' => array(
            __('No manual handling of the drugs', 'axis-theme'),
            __('Closed circuit, sterile disposable, cartridges', 'axis-theme'),
            __('Contained chemical contamination', 'axis-theme')   
        )
    ],
    [
        'icon' => 'chemomaker-icon-patient',
        'title' => __('Patient Safety', 'axis-theme'),
        'list' => array(
            __('Barcode + RFID double check', 'axis-theme'),
            __('Patient labels generated automatically', 'axis-theme'),
            __('Can be verified at administration', 'axis-theme')
        )
    ],
    [
        'icon' => 'chemomaker-icon-accuracy',
        'title' => __('Dosing Accuracy', 'axis-theme'),
        'list' => array(
            __('Real-time gravimetric control', 'axis-theme'),
            __('Accuracy up to 1%', 'axis-theme'),
            __('Dosed directly in the final container', 'axis-theme')
        )
    ],
    [
        'icon' => 'chemomaker-icon-cost',
        'title' => __('Cost Optimization', 'axis-theme'),
        'list' => array(
            __('Optimized use of leftover drug quantities', 'axis-theme'),
            __('AI that optimizes the use of drugs', 'axis-theme'),
            __('Reduced drug costs', 'axis-theme')
        )
    ],
    [
        'icon' => 'chemomaker-icon-speed',
        'title' => __('Productivity', 'axis-theme'),
        'list' => array(
            __('Up to 30 compoundings per hour', 'axis-theme'),
            __('12 containers and 16 drugs per batch', 'axis-theme'),
            __('Runs without constaner supervision', 'axis-theme')
        )
    ],
    [
        'icon' => 'chemomaker-icon-install',
        'title' => __('Easy Installation', 'axis-theme'),
        'list' => array(
            __('Table-top, 30kg', 'axis-theme'),
            __('Fits a class II laminar flow hood', 'axis-theme'),
            __('Removable parts, easy to sterilize', 'axis-theme')
        )
    ]
];

get_header(); ?>

<div class="prd-hero" style="background-image: url('https://axismedical.gr/wp-content/uploads/2026/11/chemomaker-dosing.jpg');">

    <div class="prd-hero-overlay"></div>

    <section class="prd-hero-main">
        <div class="prd-hero-tag"><?php _e('Hospital Pharmacy Automation', 'axis-theme'); ?></div>
        <div class="prd-hero-title">ChemoMaker+</div>
        <div class="prd-hero-text"><?php _e('Fully automated compounding of patient specific chemotherapy, safe for operators and patients', 'axis-theme'); ?></div>
        <a href="<?php echo axis_url('contact-us/'); ?>" class="prd-prim-button"><?php _e('Request a Demo', 'axis-theme'); ?></a>
    </section>

</div>

<div class="prd-layout black">

    <section class="prd-content main">

        <div class="prd-cont-column">
            
            <div class="prd-header">
                <span class="prd-sub-title"><?php _e('-- What is it', 'axis-theme'); ?></span>
                <div class="prd-title white"><?php _e('Automated Compunding of Anticancer Drugs', 'axis-theme'); ?></div>
            </div>
            
            <div class="prd-feat-desc"><?php _e('A compact table-top system that doses chemotherapy straight into the final container, inside the class II laminar flow hood you already have', 'axis-theme'); ?></div>
        
            <ul class="prd-list">
                <li>
                    <span class="prd-list-title"><?php _e('Up to 1%', 'axis-theme'); ?></span>
                    <span class="prd-list-desc"><?php _e('Dosing Accuracy', 'axis-theme'); ?></span>
                </li>
                <li>
                    <span class="prd-list-title"><?php _e('Barcode + RFID', 'axis-theme'); ?></span>
                    <span class="prd-list-desc"><?php _e('Double check on every dose', 'axis-theme'); ?></span>
                </li>
                <li style="border-bottom: none !important;">
                    <span class="prd-list-title"><?php _e('Up to 30', 'axis-theme'); ?></span>
                    <span class="prd-list-desc"><?php _e('Compoundings per hour', 'axis-theme'); ?></span>
                </li> 
            </ul>
        
        </div>

        <div class="prd-img"><?php echo axis_icon('chemomaker-product-front'); ?></div>

    </section>

</div>

<div class="prd-layout white">

    <section class="prd-content">

        <div class="prd-header">
            <span class="prd-sub-title"><?php _e('-- Key Features', 'axis-theme'); ?></span>
            <div class="prd-title black"><?php _e('Safe, Traceable, and Productive', 'axis-theme'); ?></div>
        </div>

        <div class="prd-feat-cards">

            <div class="prd-feat-card">
                <div class="prd-feat-img"><?php echo axis_icon('chemomaker-dosing'); ?></div>
                <div class="prd-feat-cnt">
                    <span class="prd-feat-title"><?php _e('Safety and Accuracy', 'axis-theme'); ?></span>
                    <span class="prd-feat-text"><?php _e('A real-time gravimetric cell weighs every dose, while sterile disposable cartridges keep the drug in a closed circuit, away from the operator.', 'axis-theme'); ?></span>
                </div>
            </div>

            <div class="prd-feat-card">
                <div class="prd-feat-img"><?php echo axis_icon('chemomaker-trace-1'); ?></div>
                <div class="prd-feat-cnt">
                    <span class="prd-feat-title"><?php _e('Traceability', 'axis-theme'); ?></span>
                    <span class="prd-feat-text"><?php _e('Drugs, containers, holders, and cartridges are checked by barcode and RFID, and every dose leaves with its own patient label.', 'axis-theme'); ?></span>
                </div>
            </div>

            <div class="prd-feat-card">
                <div class="prd-feat-img"><?php echo axis_icon('chemomaker-software'); ?></div>
                <div class="prd-feat-cnt">
                    <span class="prd-feat-title"><?php _e('Capacity and Software', 'axis-theme'); ?></span>
                    <span class="prd-feat-text"><?php _e('ChemoPlan imports prescriptions over HL7 and plans each batch of up to 12 containers and 16 drugs, which then runs unattended.', 'axis-theme'); ?></span>
                </div>
            </div>

        </div>

    </section>

</div>

<div class="prd-layout black">

    <section class="prd-content">

        <div class="prd-header">
            <span class="prd-sub-title"><?php _e('-- Technical Specifications', 'axis-theme'); ?></span>
            <div class="prd-title white"><?php _e('ChemoMaker+', 'axis-theme'); ?></div>
        </div>

        <div class="prd-spec-grid">
            <?php foreach ($specs as $spec) : ?>
                <div class="prd-spec-card">
                    <div class="prd-spec-title"><?php echo esc_html($spec['spec-title']); ?></div>
                    <div class="prd-spec-text"><?php echo esc_html($spec['spec-desc']); ?></div>
                </div>
            <?php endforeach; ?>
        </div>

    </section>

</div>

<div class="prd-layout white">

    <section class="prd-content">

        <div class="prd-header">
            <span class="prd-sub-title"><?php _e('-- Benefits', 'axis-theme'); ?></span>
            <div class="prd-title black"><?php _e('Safer, More Accurate, More Efficient', 'axis-theme'); ?></div>
        </div>

        <div class="prd-card-grid">
            <?php foreach ($benefits as $benefit) : ?>
                <div class="prd-card">
                    <div class="prd-top-card">
                        <div><?php echo axis_icon($benefit['icon']); ?></div>
                        <div class="prd-card-title"><?php echo esc_html($benefit['title']); ?></div>
                    </div>
                    <ul>
                        <?php foreach ($benefit['list'] as $li) : ?>
                            <li><?php echo esc_html($li); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="prd-copyright">AXIS Medical Construction, Chemomaker+ is manufactured by BioValley Investments Partner S.p.A, Trieste, Italy</div>

    </section>

</div>

<?php wp_footer(); ?>