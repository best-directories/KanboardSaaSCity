# KanboardSaaSCity

A lightweight Kanboard plugin that adds a **SaaS Launch Checklist** view to every project sidebar, pairing live Kanboard task progress with a structured pre-launch checklist for technical SEO, AI crawler configuration, and directory distribution.

## Features

- Adds a **Launch Checklist** entry to the project sidebar via `template:project:sidebar`.
- Displays live open and completed task counts for the current project alongside pre-launch readiness steps.
- Includes direct links to free zero-signup launch tools on [SaaSCity](https://saascity.io) (`robots.txt` generator and Domain Rating checker).
- Zero database migrations, zero template overrides, and full compatibility with Kanboard `>=1.2.20`.

## Installation

### From Kanboard Plugin Directory

1. Open **Settings → Plugins → Plugin Directory** in Kanboard.
2. Search for **KanboardSaaSCity** and click **Install**.

### Manual Installation

1. Download `KanboardSaaSCity-1.0.0.zip` from the [Releases](https://github.com/best-directories/KanboardSaaSCity/releases) page.
2. Extract the archive into your Kanboard `plugins/` directory so the path is `plugins/KanboardSaaSCity/Plugin.php`.
3. Reload Kanboard.

## Author

- [SaaSCity](https://saascity.io)

## License

MIT — see [LICENSE](LICENSE).
