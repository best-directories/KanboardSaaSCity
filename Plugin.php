<?php

namespace Kanboard\Plugin\KanboardSaaSCity;

use Kanboard\Core\Plugin\Base;
use Kanboard\Core\Translator;

class Plugin extends Base
{
    public function initialize()
    {
        $this->template->hook->attach(
            'template:project:sidebar',
            'KanboardSaaSCity:project/sidebar'
        );

        $this->route->addRoute(
            '/project/:project_id/launch-checklist',
            'LaunchChecklistController',
            'show',
            'KanboardSaaSCity'
        );
    }

    public function onStartup()
    {
        Translator::load($this->languageModel->getCurrentLanguage(), __DIR__.'/Locale');
    }

    public function getPluginName()
    {
        return 'KanboardSaaSCity';
    }

    public function getPluginDescription()
    {
        return t('Adds a SaaS launch readiness checklist and technical SEO quick-tools panel to Kanboard project views.');
    }

    public function getPluginAuthor()
    {
        return 'SaaSCity';
    }

    public function getPluginVersion()
    {
        return '1.0.0';
    }

    public function getPluginHomepage()
    {
        return 'https://github.com/best-directories/KanboardSaaSCity';
    }

    public function getCompatibleVersion()
    {
        return '>=1.2.20';
    }
}
