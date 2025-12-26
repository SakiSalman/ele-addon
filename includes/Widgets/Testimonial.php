<?php

namespace Saki\EleAddons\Widgets;


!defined('ABSPATH') && exit;

class Testimonial extends \Elementor\Widget_Base
{

    // use \Saki\EleAddons\App\Traits\Singletion;


    // This trait was causing the 500 error. Comment it out for now.
    // If you need it, ensure the file exists and has no errors.
    // use \Saki\EleAddons\App\Traits\Singletion;

    public function get_style_drepends(): array
    {
        return ['ela-testimonial-style'];
    }

    public function get_name(): string
    {
        return 'saki_testimonial';
    }

    public function get_title(): string
    {
        return esc_html__('Ele Testimonials', 'elementor-saki-widgets');
    }

    public function get_icon(): string
    {
        return 'eicon-testimonial';
    }

    public function get_categories(): array
    {
        return ['general'];
    }

    public function get_keywords(): array
    {
        return ['testimonial', 'review', 'client', 'feedback'];
    }

    /**
     * Enqueue widget styles.
     */
    public function get_style_depends(): array
    {
        return ['ela-testimonial-style'];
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
                'label' => esc_html__('Testimonials', 'elementor-saki-widgets'),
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

        $this->add_control(
            'testimonials_list',
            args: [
                'label' => esc_html__('Testimonials List', 'elementor-saki-widgets'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'testimonial_text' => esc_html__('This is an amazing service! It completely transformed our workflow. The team is professional, responsive, and delivers excellent results. Highly recommended!', 'elementor-saki-widgets'),
                        'author_name' => esc_html__('Jane Doe', 'elementor-saki-widgets'),
                        'author_title' => esc_html__('CEO, Tech Innovations', 'elementor-saki-widgets'),
                    ],
                    [
                        'testimonial_text' => esc_html__('I was skeptical at first, but after trying it out, I\'m a true believer. It\'s intuitive, powerful, and has saved us countless hours.', 'elementor-saki-widgets'),
                        'author_name' => esc_html__('John Smith', 'elementor-saki-widgets'),
                        'author_title' => esc_html__('Product Manager, Creative Co.', 'elementor-saki-widgets'),
                    ],
                    [
                        'testimonial_text' => esc_html__('I was skeptical at first, but after trying it out, I\'m a true believer. It\'s intuitive, powerful, and has saved us countless hours.', 'elementor-saki-widgets'),
                        'author_name' => esc_html__('John Smith', 'elementor-saki-widgets'),
                        'author_title' => esc_html__('Product Manager, Creative Co.', 'elementor-saki-widgets'),
                    ],
                ],
                'title_field' => '{{{ author_name }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function content_template()
    {
        ?>
        <# if ( ! settings.testimonials_list || ! settings.testimonials_list.length ) { return; } #>

            <div class="ela-testimonial-container">
                <# _.each( settings.testimonials_list, function( item ) { #>
                    <div class="testimonial-card">
                        <blockquote>
                            <p>{{{ item.testimonial_text }}}</p>
                        </blockquote>

                        <div class="testimonial-author">
                            <# if ( item.author_image && item.author_image.url ) { #>
                                <img src="{{ item.author_image.url }}" alt="{{ item.author_name }}">
                                <# } #>

                                    <div class="author-info">
                                        <p class="author-name">{{ item.author_name }}</p>
                                        <p class="author-title">{{ item.author_title }}</p>
                                    </div>
                        </div>
                    </div>
                    <# }); #>
            </div>
            <?php
    }


    protected function render(): void
    {
        $settings = $this->get_settings_for_display();

        if (empty($settings['testimonials_list'])) {
            return;
        }
        ?>
            <div class="ela-testimonial-container">
                <?php foreach ($settings['testimonials_list'] as $index => $item): ?>
                    <div class="testimonial-card">
                        <blockquote>
                            <p><?php echo $this->parse_text_editor($item['testimonial_text']); ?></p>
                        </blockquote>
                        <div class="testimonial-author">
                            <?php if (!empty($item['author_image']['url'])): ?>
                                <img src="<?php echo esc_url($item['author_image']['url']); ?>"
                                    alt="<?php echo esc_attr($item['author_name']); ?>">
                            <?php endif; ?>
                            <div class="author-info">
                                <p class="author-name"><?php echo esc_html($item['author_name']); ?></p>
                                <p class="author-title"><?php echo esc_html($item['author_title']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php
    }
}