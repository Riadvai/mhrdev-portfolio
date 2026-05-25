<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Elementor_Jayden_Home_Hero_Section_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home_hero_section';
    }

    public function get_title() {
        return __( 'Home One Hero Section', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-heading';
    }

    public function get_categories() {
        return [ 'jayden' ];
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'hero_content_section',
            [
                'label' => __( 'Hero Content', 'jayden-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Location and time
        $this->add_control(
            'location_time',
            [
                'label' => __( 'Location & Time', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'San Francisco, CA 10:24 AM', 'jayden-core' ),
            ]
        );

        // Subtitle
        $this->add_control(
            'subtitle',
            [
                'label' => __( 'Subtitle', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Introduction', 'jayden-core' ),
            ]
        );

        // Title
        $this->add_control(
            'main_title',
            [
                'label' => __( 'Main Title', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( 'Making Your World a Pain <br> Free Experience', 'jayden-core' ),
            ]
        );

        // Description
        $this->add_control(
            'description',
            [
                'label' => __( 'Description', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( "My passion lies in crafting elegant, straightforward digital experiences. <br> It's a love for simplicity, pure and simple", 'jayden-core' ),
            ]
        );

        // Tags Repeater
        $tag_repeater = new \Elementor\Repeater();

        $tag_repeater->add_control(
            'tag_text',
            [
                'label' => __( 'Tag Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Branding', 'jayden-core' ),
            ]
        );

        $tag_repeater->add_control(
            'tag_link',
            [
                'label' => __( 'Tag Link', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => [ 'url' => '#' ],
            ]
        );

        $this->add_control(
            'tags',
            [
                'label' => __( 'Tags', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $tag_repeater->get_controls(),
                'title_field' => '{{{ tag_text }}}',
                'default' => [
                    [ 'tag_text' => 'Branding' ],
                    [ 'tag_text' => 'Art Direction' ],
                    [ 'tag_text' => 'UI Design' ],
                    [ 'tag_text' => 'Webflow Development' ],
                ],
            ]
        );
        
        $this->add_control(
    'indicator_enabled',
    [
        'label'        => __( 'Enable Indicators', 'jayden-core' ),
        'type'         => \Elementor\Controls_Manager::SWITCHER,
        'label_on'     => __( 'Yes', 'jayden-core' ),
        'label_off'    => __( 'No', 'jayden-core' ),
        'return_value' => 'yes',
        'default'      => 'yes',
    ]
);

        // Indicators Repeater
        $indicator_repeater = new \Elementor\Repeater();

        $indicator_repeater->add_control(
            'indicator_title',
            [
                'label' => __( 'Indicator Title', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Net Worth Gross',
            ]
        );

        $indicator_repeater->add_control(
            'indicator_number',
            [
                'label' => __( 'Number', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 20,
            ]
        );

        $indicator_repeater->add_control(
            'indicator_suffix',
            [
                'label' => __( 'Suffix', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'M+',
            ]
        );

        $this->add_control(
            'indicators',
            [
                'label' => __( 'Indicators', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $indicator_repeater->get_controls(),
                'title_field' => '{{{ indicator_title }}}',
                'default' => [
                    [
                        'indicator_title' => 'Net Worth Gross',
                        'indicator_number' => 20,
                        'indicator_suffix' => 'M+',
                    ],
                    [
                        'indicator_title' => 'Success Rate',
                        'indicator_number' => 98,
                        'indicator_suffix' => '%',
                    ],
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        ?>
       
            <!-- section-hero -->
            <section class="section-hero" id="home">
                <div class="tf-container">
                    <div class="row">
                        <div class="offset-xxl-5 col-xxl-7 offset-xl-4 col-xl-7 offset-lg-2 col-lg-8">
                            <div class="icon-gradient"></div>
                            <div class="text-body-1 infor split-text split-lines-transform"><?php echo esc_html( $s['location_time'] ); ?></div>
                            <div class="main-title">
                                <div class="text-body-1 dot-before subtitle"><?php echo esc_html( $s['subtitle'] ); ?></div>
                                <h1 class="title split-text effect-right"><?php echo $s['main_title']; ?></h1>
                                <div class="text-body-2 text"><?php echo $s['description']; ?></div>
                            </div>
                            <div class="indicators">
                                <ul class="list-tags">
                                    <?php foreach ( $s['tags'] as $tag ) : ?>
                                        <li><a class="text-body-2" href="<?php echo esc_url( $tag['tag_link']['url'] ); ?>"><?php echo esc_html( $tag['tag_text'] ); ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                                 <?php if ( $s['indicator_enabled'] == 'yes' ): ?>
                                <div class="indicators-wrap">
                                    <?php foreach ( $s['indicators'] as $ind ) : ?>
                                        <div class="indicators-item wow fadeInUp">
                                            <div class="text-body-1 dot-before indicators-title"><?php echo esc_html( $ind['indicator_title'] ); ?></div>
                                            <div class="wg-counter style-1">
                                                <div class="flex align-items-center justify-content-end">
                                                    <div class="odometer text-display-2" data-number="<?php echo esc_attr( $ind['indicator_number'] ); ?>">
                                                        10
                                                    </div>
                                                    <span class="sub-odo text-display-2"><?php echo esc_html( $ind['indicator_suffix'] ); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- /section-hero -->
       
        <?php
    }
}
