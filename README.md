
# RSSBundle

| State       | Description                                                                                                          |
|-------------|----------------------------------------------------------------------------------------------------------------------|
| Build       | ![Build Status](https://github.com/AjroudSoftwares/RSS/actions/workflows/Main_RSS_Bundle_Workflow.yml/badge.svg)     |
| Coverage    | ![Coverage Status](https://github.com/AjroudSoftwares/RSS/actions/workflows/Main_RSS_Bundle_Workflow.yml/badge.svg)  |
| License     | MIT                                                                                                                  |

## Install

To install the RSSBundle, use Composer:

```bash
composer require ajroudsoftwares/rssbundle
```

## Usage

To use the RSSBundle, configure it in your Symfony application. Add the following configuration to your `config/packages/rss_bundle.yaml`:

```yaml
RSSBundle:
  cache:
    expire: 3600
    dir: '%kernel.cache_dir%/rss'
    user_agent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'
```

Then, you can use the `RSSFeed` service in your application:

```php
use AjroudSoftwares\RSSBundle\Service\RSSFeed;

// Example usage
$rssFeed = $this->get(RSSFeed::class);
$rssContent = $rssFeed->loadRss('https://example.com/rss');
```

## Contribute

To contribute to the RSSBundle, follow these steps:

1. Fork the repository.
2. Create a new branch for your feature or bugfix.
3. Make your changes and commit them.
4. Push your changes to your fork.
5. Create a pull request to the main repository.

Please ensure your code follows the project's coding standards and includes appropriate tests.
```