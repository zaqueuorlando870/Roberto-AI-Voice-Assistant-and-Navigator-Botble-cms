<?php

namespace Botble\VoiceSearch\Forms\Settings;

use Botble\VoiceSearch\Http\Requests\Settings\VoiceSearchSettingRequest;
use Botble\Base\Forms\FieldOptions\CheckboxFieldOption;
use Botble\Base\Forms\FieldOptions\NumberFieldOption;
use Botble\Base\Forms\FieldOptions\RadioFieldOption;
use Botble\Base\Forms\FieldOptions\SelectFieldOption;
use Botble\Base\Forms\FieldOptions\TextFieldOption;
use Botble\Base\Forms\Fields\HtmlField;
use Botble\Base\Forms\Fields\NumberField;
use Botble\Base\Forms\Fields\OnOffCheckboxField;
use Botble\Base\Forms\Fields\RadioField;
use Botble\Base\Forms\Fields\RepeaterField;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Setting\Forms\SettingForm;

class VoiceSearchSettingForm extends SettingForm
{
    public function setup(): void
    {
        parent::setup();

        $this
            ->setSectionTitle(trans('plugins/voice-search::voice-search.name'))
            ->setSectionDescription(trans('plugins/voice-search::voice-search.description'))
            ->setValidatorClass(VoiceSearchSettingRequest::class)
            ->add(
                'voice_search_enabled',
                OnOffCheckboxField::class,
                CheckboxFieldOption::make()
                    ->label(trans('plugins/voice-search::voice-search.enable'))
                    ->value($voiceSearchEnabled = setting('voice_search_enabled', true))
            )
            ->addOpenCollapsible('voice_search_enabled', '1', $voiceSearchEnabled == '1')
            ->add(
                'voice_search_position_bottom',
                NumberField::class,
                NumberFieldOption::make()
                    ->label(trans('plugins/voice-search::voice-search.position_bottom'))
                    ->helperText(trans('plugins/voice-search::voice-search.position_bottom_helper'))
                    ->value(setting('voice_search_position_bottom', 90))
            )
            ->add(
                'voice_search_position_right',
                NumberField::class,
                NumberFieldOption::make()
                    ->label(trans('plugins/voice-search::voice-search.position_right'))
                    ->helperText(trans('plugins/voice-search::voice-search.position_right_helper'))
                    ->value(setting('voice_search_position_right', 40))
            )
            ->addCloseCollapsible('voice_search_enabled', '1');
    }
}
