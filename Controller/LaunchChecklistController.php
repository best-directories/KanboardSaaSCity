<?php

namespace Kanboard\Plugin\KanboardSaaSCity\Controller;

use Kanboard\Controller\BaseController;

class LaunchChecklistController extends BaseController
{
    public function show()
    {
        $project = $this->getProject();
        $openTasks = $this->taskFinderModel->countByProjectId($project['id'], array(1));
        $closedTasks = $this->taskFinderModel->countByProjectId($project['id'], array(0));

        $checklist = array(
            array(
                'section' => 'Technical SEO & AI Crawlers',
                'items' => array(
                    'Verify HTTPS redirect, canonical tags, and XML sitemap at /sitemap.xml',
                    'Configure robots.txt directives for search engines and AI crawlers (GPTBot, ClaudeBot, PerplexityBot)',
                    'Validate Open Graph and Twitter card metadata on homepage and pricing pages',
                ),
            ),
            array(
                'section' => 'Directory & Launch Distribution',
                'items' => array(
                    'Prepare 60-character tagline, 1280x800 product screenshot, and founder maker comment',
                    'Measure baseline Domain Rating before launch outreach',
                    'Submit product listing to launch directories and schedule launch week',
                ),
            ),
            array(
                'section' => 'Post-Launch Tracking',
                'items' => array(
                    'Tag launch links with utm_source, utm_medium, and utm_campaign parameters',
                    'Monitor referral signups, backlink indexing, and first-week activation rate',
                ),
            ),
        );

        $this->response->html($this->helper->layout->project('KanboardSaaSCity:checklist/show', array(
            'project' => $project,
            'title' => $project['name'].' - '.t('SaaS Launch Checklist'),
            'open_tasks' => $openTasks,
            'closed_tasks' => $closedTasks,
            'checklist' => $checklist,
        )));
    }
}
