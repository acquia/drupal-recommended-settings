# Acquia Drupal Recommended Settings
The Acquia Drupal Recommended Settings plugin adds the recommended settings to
the Drupal project, so developers won't have to edit settings.php manually.

The recommended settings includes:
- The required database credentials.
- Configuration sync directory path.
- File directory path i.e public/private etc.
- Acquia site studio sync directory path.

It allows your websites to be easily installed in both Acquia Cloud IDE & local
and deployable on Acquia Cloud.

## Installation

PHP 8.1 or newer is supported. Composer selects a compatible version of Drush
12, 13, or 14 for the installed PHP and Drupal versions. Drush 14 requires
PHP 8.4 or newer; PHP 8.1 projects can continue using Drush 12.

### Install using Composer

```
composer require acquia/drupal-recommended-settings
```

### Multi-site features with Acquia DRS
The Drupal Recommended Settings offer the multi-site feature out of the box.
To configure a multi-site, run the following command, and the plugin will
automatically generate the settings.php in the backend.
```
drush site:install --uri site1
```

The plugin offers various events that allow you to implement custom logic based
on when these events are triggered. You can find the examples of such
implementations from [here](examples).

# Quick examples
### Generate settings with default credentials for the default site:
```
./vendor/bin/drush init:settings
```

### Set up a new site with custom credentials for the local environment:
```
./vendor/bin/drush init:settings --database=site1 --username=myuser --password=mypass --host=127.0.0.1 --port=1234 --uri=site1
```

---

## Customizing File Operations

By default, DRS copies a set of opinionated settings files into your project.
You can now take full control of which files get copied, what content gets
added to them, and even skip files you do not want.

> **To learn more about customizing operations, including advanced usage, schema details, and more examples, see [docs/how-to-use-operations.md](docs/how-to-use-operations.md).**


## Compatibility tests

CI tests PHP 8.1 with Drush 12, PHP 8.3 with Drush 13, and PHP 8.5 with
Drush 13 and 14. It installs the Composer plugins and exercises settings file
operations and command initialization, including hash-salt generation.

Run the Drush 14 checks locally on PHP 8.4 or newer:

```bash
composer update --with='drush/drush:^14' --with='phpunit/phpunit:^11'
php -d zend.assertions=1 vendor/bin/phpunit
```

# License

Copyright (C) 2023 Acquia, Inc.

This program is free software: you can redistribute it and/or modify it under
the terms of the GNU General Public License version 2 as published by the
Free Software Foundation.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
See the GNU General Public License for more details.
