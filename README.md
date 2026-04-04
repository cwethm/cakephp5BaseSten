# CakePHP 5 Codespaces Quickstart

A lightweight GitHub template starter for CakePHP 5 apps using GitHub Codespaces, MySQL, Xdebug, PHPUnit, and VS Code tasks.

## What this is

This repository is meant to be used as a reusable starter/template for new CakePHP 5 projects.
It provides:

- GitHub Codespaces configuration
- MySQL service via Docker Compose
- Xdebug wiring
- PHPUnit starter config
- VS Code tasks and launch config
- Starter `config/app_local.php`

## What this is not

This is **not** a full CakePHP application by itself.
You should either:

1. Create a new app from `cakephp/app`, then copy these files in, or
2. Use this repo as your base and replace the placeholder application files with a real CakePHP app skeleton.

## Suggested setup

```bash
composer create-project cakephp/app .
cp -r /path/to/this/template/.devcontainer .
cp -r /path/to/this/template/.vscode .
cp config/app_local.php config/app_local.php
cp phpunit.xml.dist phpunit.xml.dist
cp tests/bootstrap.php tests/bootstrap.php
```

Then in Codespaces:

```bash
composer install
composer run migrate
composer run migrate:test
composer run serve
```

## App URL

The app runs on port `8765`.

## Testing

```bash
composer run test
composer run test:coverage
```

## Debugging

Set `XDEBUG_MODE=debug,develop` in `.devcontainer/devcontainer.json` and rebuild the Codespace.
