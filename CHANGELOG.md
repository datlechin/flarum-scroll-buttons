# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.0.0] - 2026-12-22

### Changed

- **Breaking:** Requires Flarum 2.0.
- **Breaking:** The translation namespace is now `datlechin-scroll-buttons` instead of `datlechin-flarum-scroll-buttons`.
- The buttons use the forum's primary button colors.
- Scrolling to the top or bottom of a page other than a discussion is smooth again.
- On right-to-left forums, the buttons are in the bottom left corner.

### Fixed

- On phones, the buttons were covered by the tab bar of [Mobile Tab](https://github.com/android-com-pl/mobile-tab).
- The buttons had no label for screen readers.

### Removed

- The unused `scrollToTopIcon` and `scrollToBottomIcon` forum attributes.

[2.0.0]: https://github.com/datlechin/flarum-scroll-buttons/compare/v2.0.0-beta.1...v2.0.0
