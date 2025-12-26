<?php

namespace Saki\EleAddons\Widgets;

!defined('ABSPATH') && exit;


class Base
{
    use \Saki\EleAddons\App\Traits\Singletion;
    public function init()
    {
        add_action('elementor/widgets/register', [$this, 'register_widgets']);

        add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_styles']);

    }

    public function enqueue_styles()
    {
        // wp_enqueue_style(
        //     'ela-testimonial-style',
        //     ELE_ADDONS_URL . 'assets/css/widgets/ela-testimonial.css',
        //     [],
        //     ELE_ADDONS_VERSION
        // );
    }

    public function enqueue_scripts()
    {
        wp_enqueue_style(
            'ela-addon-slider-style',
            ELE_ADDONS_URL . 'assets/css/widgets/ela-slider.css',
            [],
            ELE_ADDONS_VERSION
        );
        wp_register_style(
            'ela-testimonial-style',
            ELE_ADDONS_URL . 'assets/css/widgets/ela-testimonial.css',
            [],
            ELE_ADDONS_VERSION
        );

        // wp_register_style(
        //     'ela-addon-slider-style',
        //     ELE_ADDONS_URL . 'assets/css/widgets/ela-slider.css',
        //     [],
        //     ELE_ADDONS_VERSION
        // );
        wp_register_style(
            'swiper',
            ELE_ADDONS_URL . 'assets/vendor/swiper/swiper-bundle.min.css',
            [],
            '11.2.10'
        );

        wp_enqueue_script(
            'ela-addon',
            ELE_ADDONS_URL . 'assets/js/main.js',
            [],
            ELE_ADDONS_VERSION,
            true
        );
        wp_enqueue_script(
            'swiper',
            ELE_ADDONS_URL . 'assets/vendor/swiper/swiper-bundle.min.js',
            [],
            '11.2.10',
            true
        );

    }

    function register_widgets($widgets_manager)
    {

        // $widgets_manager->register(
        //     BasicWidget::get_instance(),
        // );
        // $widgets_manager->register(
        //     Testimonial::get_instance()
        // );

        $widgets_manager->register(new Testimonial());
        $widgets_manager->register(new Slider());


    }
}
