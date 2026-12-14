# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/en/1.0.0/)
and this project adheres to [Semantic Versioning](http://semver.org/spec/v2.0.0.html).

## [1.2.0] - 2026-12-13
### Added
- Support for phpBB 3.3

### Fixed
- Logging in always failed with "The submitted form was invalid" on phpBB 3.2.6 and later, because the form was missing the login form token
- Guests logging in from a page served through app.php (such as the FAQ) were redirected to a missing page afterward
- Logging in from the header form on the full login page lost the page the user was trying to reach; the header form is now hidden on any page that already shows phpBB's full login form
- On narrow screens prosilver copied the form into the Quick Links menu, duplicating its input IDs; the form is now kept out of that menu and hidden below 700px, where the normal Login link remains
- The ACP version check never worked, because the version-check block was outside "extra" in composer.json

### Changed
- Minimum PHP version is now 5.4.7, matching phpBB 3.2
- Fixed the GitHub Actions workflow (HTTPS clone of phpBB, correct extension path)

## [1.1.0] - 2018-04-24
### Added
- Support for subsilver2

### Changed
- Updated for phpBB 3.2
- Moved the inline CSS into a separate file

## [1.0.0] - 2014-12-15
- First release for phpBB 3.1, ported from the Prime Quick Login MOD for phpBB 3.0
