<div class="page-header">
    <h2><?= t('SaaS Launch Readiness Checklist') ?></h2>
</div>

<div class="panel">
    <p>
        <strong><?= $this->text->e($project['name']) ?></strong>:
        <?= t('%d open tasks', $open_tasks) ?> &middot;
        <?= t('%d completed tasks', $closed_tasks) ?>
    </p>
</div>

<?php foreach ($checklist as $group): ?>
    <div class="panel">
        <h3><?= $this->text->e($group['section']) ?></h3>
        <ul>
            <?php foreach ($group['items'] as $item): ?>
                <li><?= $this->text->e($item) ?></li>
            <?php endforeach ?>
        </ul>
    </div>
<?php endforeach ?>

<div class="panel">
    <h3><?= t('Free Launch & SEO Utilities') ?></h3>
    <ul>
        <li>
            <a href="https://saascity.io/free-tools/robots-txt-generator" target="_blank" rel="noopener noreferrer">
                <?= t('AI Crawler robots.txt Generator') ?>
            </a>
        </li>
        <li>
            <a href="https://saascity.io/free-tools/domain-rating-checker" target="_blank" rel="noopener noreferrer">
                <?= t('Domain Rating Checker') ?>
            </a>
        </li>
        <li>
            <a href="https://saascity.io" target="_blank" rel="noopener noreferrer">
                <?= t('SaaSCity Launch Directory') ?>
            </a>
        </li>
    </ul>
</div>
