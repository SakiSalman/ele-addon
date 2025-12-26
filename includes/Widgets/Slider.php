<?php

namespace Saki\EleAddons\Widgets;


!defined('ABSPATH') && exit;

class Slider extends \Elementor\Widget_Base
{

    // use \Saki\EleAddons\App\Traits\Singletion;


    // This trait was causing the 500 error. Comment it out for now.
    // If you need it, ensure the file exists and has no errors.
    // use \Saki\EleAddons\App\Traits\Singletion;

    public function get_style_depends(): array
    {
        return [
            'ela-addon-slider-style',
            'swiper',
        ];
    }

    public function get_script_depends(): array
    {
        return ['swiper'];
    }


    public function get_name(): string
    {
        return 'testimonial_slider';
    }

    public function get_title(): string
    {
        return esc_html__('Ele Slider', 'elementor-saki-widgets');
    }

    public function get_icon(): string
    {
        return 'eicon-apps';
    }

    public function get_categories(): array
    {
        return ['general'];
    }

    public function get_keywords(): array
    {
        return ['testimonial', 'review', 'client', 'feedback', 'slider'];
    }

    protected function register_controls(): void
    {

        // This check is a good practice to prevent errors if Elementor is somehow not loaded.
        if (!class_exists('Elementor\Repeater')) {
            return;
        }

        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Slides', 'elementor-saki-widgets'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'testimonial_text',
            [
                'label' => esc_html__('Testimonial', 'elementor-saki-widgets'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'rows' => 4,
                'default' => esc_html__('This is an amazing service! It completely transformed our workflow.', 'elementor-saki-widgets'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'author_image',
            [
                'label' => esc_html__('Author Image', 'elementor-saki-widgets'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_control(
            'author_name',
            [
                'label' => esc_html__('Author Name', 'elementor-saki-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('John Doe', 'elementor-saki-widgets'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'author_title',
            [
                'label' => esc_html__('Author Title', 'elementor-saki-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('CEO, Example.com', 'elementor-saki-widgets'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'star',
            [
                'label' => esc_html__('Star', 'elementor-saki-widgets'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 5,
                'step' => 1,
                'default' => 5,
            ]
        );

        $this->add_control(
            'slider_list',
            args: [
                'label' => esc_html__('Slider List', 'elementor-saki-widgets'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'testimonial_text' => esc_html__('This is an amazing service! It completely transformed our workflow. The team is professional, responsive, and delivers excellent results. Highly recommended!', 'elementor-saki-widgets'),
                        'author_name' => esc_html__('Jane Doe', 'elementor-saki-widgets'),
                        'author_title' => esc_html__('CEO, Tech Innovations', 'elementor-saki-widgets'),
                        'star' => 5,
                        'author_image' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
                    ],
                    [
                        'testimonial_text' => esc_html__('This is an amazing service! It completely transformed our workflow. The team is professional, responsive, and delivers excellent results. Highly recommended!', 'elementor-saki-widgets'),
                        'author_name' => esc_html__('Jane Doe', 'elementor-saki-widgets'),
                        'author_title' => esc_html__('CEO, Tech Innovations', 'elementor-saki-widgets'),
                        'star' => 5,

                    ],
                    [
                        'background_image' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
                        'testimonial_text' => esc_html__('This is an amazing service! It completely transformed our workflow. The team is professional, responsive, and delivers excellent results. Highly recommended!', 'elementor-saki-widgets'),
                        'author_name' => esc_html__('Jane Doe', 'elementor-saki-widgets'),
                        'author_title' => esc_html__('CEO, Tech Innovations', 'elementor-saki-widgets'),
                        'star' => 5,
                    ],
                ],
                'title_field' => '{{{ author_name }}}',
            ]
        );

        $this->end_controls_section();


        // Slider Settings Section

        $this->start_controls_section(
            'slider_section',
            [
                'label' => esc_html__('Slider Settings', 'elementor-saki-widgets'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'slides_per_view',
            [
                'label' => esc_html__('Slides Per View', 'elementor-saki-widgets'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 4,
                'step' => 1,
                'default' => 3,
                'frontend_available' => true
            ]
        );

        $this->add_control(
            'show_navigation',
            [
                'label' => esc_html__('Show navigation', 'elementor-saki-widgets'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Show', 'elementor-saki-widgets'),
                'label_off' => esc_html__('Hide', 'elementor-saki-widgets'),
                'return_value' => 'yes',
                'default' => 'yes',
                'frontend_available' => true
            ]
        );

        $this->end_controls_section();

        // End Slider Settings Section


    }

    protected function content_template()
    {
        ?>
        <# if ( ! settings.slider_list || ! settings.slider_list.length ) { return; } #>

            <div class="ela-swiper-slider">
                <div class="swiper testimonial-swiper">
                    <div class="swiper-wrapper">

                        <# _.each( settings.slider_list, function( item ) { #>
                            <div class="swiper-slide">
                                <div class="testimonial-card">

                                    <svg class="quote-icon" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                                    </svg>

                                    <div class="rating">
                                        <# for ( var i=0; i < item.star; i++ ) { #>
                                            <svg class="star" fill="currentColor" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <# } #>
                                    </div>

                                    <# if ( item.testimonial_text ) { #>
                                        <p class="testimonial-content">{{{ item.testimonial_text }}}</p>
                                        <# } #>

                                            <div class="testimonial-author">
                                                <# if ( item.author_image && item.author_image.url ) { #>
                                                    <img src="{{ elementor.imagesManager.getImageUrl( item.author_image ) }}"
                                                        class="author-image" alt="{{ item.author_name }}">
                                                    <# } #>
                                                        <div class="author-info">
                                                            <h4>{{{ item.author_name }}}</h4>
                                                            <p>{{{ item.author_title }}}</p>
                                                        </div>
                                            </div>

                                </div>
                            </div>
                            <# }); #>

                    </div>

                    <# if ( settings.show_navigation==='yes' ) { #>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                        <# } #>
                            <div class="swiper-pagination"></div>
                </div>
            </div>
            <?php
    }






    protected function render(): void
    {
        $settings = $this->get_settings_for_display();

        if ($settings['slider_list']) ?>

            <div class="ela-swiper-slider">
                <div class="swiper testimonial-swiper">
                    <div class="swiper-wrapper">
                        <!-- Testimonial 1 -->
                        <?php foreach ($settings['slider_list'] as $item): ?>
                            <div class="swiper-slide">
                                <div class="testimonial-card">
                                    <svg class="quote-icon" fill="currentColor" viewBox="0 0 24 24"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                                    </svg>

                                    <div class="rating">
                                        <?php for ($i = 0; $i < intval($item['star']); $i++): ?>
                                            <svg class="star" fill="currentColor" viewBox="0 0 20 20"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        <?php endfor; ?>
                                    </div>

                                    <?php if (!empty($item['testimonial_text'])): ?>
                                        <p class="testimonial-content">
                                            <?php echo esc_html($item['testimonial_text']); ?>
                                        </p>
                                    <?php endif; ?>

                                    <div class="testimonial-author">
                                        <?php if (!empty($item['author_image']['url'])): ?>
                                            <img src="<?php echo esc_url($item['author_image']['url']); ?>" class="author-image"
                                                alt="<?php echo esc_attr($item['author_name']); ?>">
                                        <?php endif; ?>
                                        <div class="author-info">
                                            <h4><?php echo esc_html($item['author_name']); ?></h4>
                                            <p><?php echo esc_html($item['author_title']); ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    </div>
                    <?php if ($settings['show_navigation'] === 'yes'): ?>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    <?php endif; ?>
                    <div class="swiper-pagination"></div>
                </div>
            </div>

            <?php
    }
}