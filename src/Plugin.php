<?php

namespace Botble\VoiceSearch;

use Botble\PluginManagement\Abstracts\PluginOperationAbstract;
use Botble\Setting\Facades\Setting;

class Plugin extends PluginOperationAbstract
{
    public static function remove(): void
    {
        Setting::delete([
            'voice_search_enabled',
            'voice_search_position_bottom',
            'voice_search_position_right',
        ]);
    }
}
