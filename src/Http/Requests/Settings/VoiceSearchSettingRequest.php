<?php

namespace Botble\VoiceSearch\Http\Requests\Settings;

use Botble\Base\Rules\OnOffRule;
use Botble\Support\Http\Requests\Request;

class VoiceSearchSettingRequest extends Request
{
    public function rules(): array
    {
        return [
            'voice_search_enabled' => new OnOffRule(),
            'voice_search_position_bottom' => ['required', 'integer', 'min:0', 'max:1000'],
            'voice_search_position_right' => ['required', 'integer', 'min:0', 'max:1000'],
        ];
    }
}
