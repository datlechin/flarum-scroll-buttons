# Scroll Buttons

[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE.md) [![Latest Stable Version](https://img.shields.io/packagist/v/datlechin/flarum-scroll-buttons.svg)](https://packagist.org/packages/datlechin/flarum-scroll-buttons) [![Total Downloads](https://img.shields.io/packagist/dt/datlechin/flarum-scroll-buttons.svg)](https://packagist.org/packages/datlechin/flarum-scroll-buttons) [![Sponsor](https://img.shields.io/github/sponsors/datlechin?logo=githubsponsors&label=Sponsor)](https://github.com/sponsors/datlechin)

A [Flarum](https://flarum.org) extension. Adds buttons to scroll to the top and bottom of the page.

![Scroll buttons on a discussion](screenshots/forum.png)

## Features

- Scroll to top and scroll to bottom buttons, shown once the page is scrolled down.
- In a discussion, the buttons go to the first and last post, even when those posts are not loaded yet.
- Each button can be turned off.

## Installation

Requires Flarum 2.0.

```sh
composer require datlechin/flarum-scroll-buttons:"*"
```

## Updating

```sh
composer update datlechin/flarum-scroll-buttons:"*"
php flarum cache:clear
```

## Settings

![The settings page](screenshots/admin.png)

| Setting | Default | Description |
| --- | --- | --- |
| Scroll to top button | On | Shows the scroll to top button. |
| Scroll to bottom button | On | Shows the scroll to bottom button. |

## Sponsors

If this extension is useful to you, you can sponsor the work via [GitHub Sponsors](https://github.com/sponsors/datlechin) or [Buy Me a Coffee](https://buymeacoffee.com/ngoquocdat).

## Links

- [Packagist](https://packagist.org/packages/datlechin/flarum-scroll-buttons)
- [GitHub](https://github.com/datlechin/flarum-scroll-buttons)
- [Discuss](https://discuss.flarum.org/d/29716)
