<li <?= $this->app->checkMenuSelection('LaunchChecklistController', 'show', 'KanboardSaaSCity') ?>>
    <?= $this->url->link(
        '<i class="fa fa-rocket fa-fw"></i> '.t('Launch Checklist'),
        'LaunchChecklistController',
        'show',
        array('plugin' => 'KanboardSaaSCity', 'project_id' => $project['id'])
    ) ?>
</li>
