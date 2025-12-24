<?php

namespace Botble\VoiceSearch\Http\Controllers\Settings;

use Botble\VoiceSearch\Forms\Settings\VoiceSearchSettingForm;
use Botble\VoiceSearch\Http\Requests\Settings\VoiceSearchSettingRequest;
use Botble\VoiceSearch\Http\Requests\Settings\ChatGPTRequest;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\Setting\Http\Controllers\SettingController;

class VoiceSearchSettingController extends SettingController
{
    public function edit()
    {
        $this->pageTitle(trans('plugins/voice-search::voice-search.name'));

        return VoiceSearchSettingForm::create()->renderForm();
    }

    public function update(VoiceSearchSettingRequest $request): BaseHttpResponse
    {
        return $this->performUpdate($request->validated());
    }
}
