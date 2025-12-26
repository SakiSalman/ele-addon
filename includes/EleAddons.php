<?php

namespace Saki\EleAddons;
if (!defined('ABSPATH')) {
    exit;
}

class EleAddons
{

    use \Saki\EleAddons\App\Traits\Singletion;

    public function init()
    {
        add_action('plugins_loaded', [$this, 'init_plugin']);
    }

    public function init_plugin()
    {
        $this->includes();
        $this->init_hooks();
    }

    private function includes()
    {
        Widgets\Base::get_instance()->init();
    }

    public function init_hooks()
    {

    }

}