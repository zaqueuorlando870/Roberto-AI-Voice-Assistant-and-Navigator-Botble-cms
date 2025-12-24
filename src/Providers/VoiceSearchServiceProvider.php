<?php

namespace Botble\VoiceSearch\Providers;

use Botble\Base\Facades\DashboardMenu;
use Botble\Base\Supports\DashboardMenu as DashboardMenuSupport;
use Botble\Base\Supports\ServiceProvider;
use Botble\Base\Traits\LoadAndPublishDataTrait;

class VoiceSearchServiceProvider extends ServiceProvider
{
    use LoadAndPublishDataTrait;

    public function boot(): void
    {
        $this
            ->setNamespace('plugins/voice-search')
            ->loadAndPublishViews()
            ->loadAndPublishConfigurations(['permissions'])
            ->loadRoutes()
            ->loadAndPublishTranslations();

        DashboardMenu::beforeRetrieving(static function (DashboardMenuSupport $dashboardMenu) {
            $dashboardMenu
                ->registerItem([
                    'id' => 'cms-plugins-voice-search',
                    'priority' => 9990,
                    'parent_id' => null,
                    'name' => 'plugins/voice-search::voice-search.name',
                    'icon' => 'ti ti-microphone',
                    'url' => fn () => route('voice-search.settings'),
                    'permissions' => ['voice-search.settings'],
                ]);

        });

        $this->app->booted(function () {
            add_filter(THEME_FRONT_FOOTER, function (?string $html): string {
                if (! setting('voice_search_enabled', true)) {
                    return $html;
                }

                return $html . view('plugins/voice-search::voice-search-button')->render();
            }, 15);
        });
    }
}
