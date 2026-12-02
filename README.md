# Titlehider (`local_titlehider`)

A Moodle local plugin that removes a user's full name from the browser page title on public profile pages, helping protect sensitive user data.

## What it does

By default, Moodle sets the browser tab title on a user's public profile page to:

```
Full Name: Public Profile
```

When this plugin's toggle is enabled, the title becomes:

```
Public Profile
```

The name visible on the page itself (the `<h1>` heading) is **not** affected — only the `<title>` tag is changed.

## Privacy and scope

- Only public profile pages (`/user/profile.php`) are affected, not course profiles (`/user/view.php`) or other pages.
- This is a title-display adjustment, not profile anonymisation or access control. Names remain in the profile heading and content.
- Existing browser history, bookmarks, and cached search results are not removed or updated by this plugin.
- Search engines may generate titles or snippets from other page content, including names.
- The plugin stores a site-wide configuration setting, but no personal data, and sends no data to external services.

## Requirements

- Minimum: Moodle 4.4. The output hook used by this plugin is not available in Moodle 4.3.
- Target compatibility: Moodle 4.4 and 4.5, subject to the release checks below. Moodle 5.x compatibility has not been established.
- PHP and database requirements are those of the Moodle version being used.
- No additional plugins or third-party services are required.

## Release status

Version `v1.0.1-rc1` is a release candidate, not a validated stable release.
The maintainer reports manual testing on a live Moodle 4.5 site. Moodle 4.4 compatibility has not been verified. No automated tests are included.

## Installation

1. Place the repository contents in `local/titlehider` within your Moodle installation. For a Git checkout, clone this repository into that directory, or rename the cloned `moodle-local_titlehider` folder to `titlehider`. The resulting path must be `local/titlehider/version.php`, not a nested plugin folder.
2. Log in as a site administrator and navigate to **Site administration** to trigger the plugin upgrade.
3. Enable name hiding using the configuration instructions below. **Hiding is disabled by default.**

## Configuration

Navigate to **Site administration → Local plugins → Titlehider** and enable the **"Hide a user's name from the title bar"** checkbox.

Save changes, then open a public profile page to check the browser tab title. Clear the checkbox and save to restore Moodle's normal title behaviour.

## Upgrade and uninstall

To upgrade, replace the plugin files in `local/titlehider` and visit **Site administration → Notifications** to complete the upgrade.

To uninstall, use **Site administration → Plugins → Plugins overview**, locate **Titlehider**, and select **Uninstall**. Remove `local/titlehider` from the server when prompted so Moodle does not offer to reinstall it. There are no plugin-owned user records or database tables to preserve.

## Validation before a stable release

Manual testing on a live Moodle 4.5 site has been reported by the maintainer. The individual checks completed were not recorded. Use a backed-up staging or development site for further validation, particularly installation, upgrade, and uninstall.

Completed automated code checks on 2 December 2026 for commit `44a34c2`:

- PHP 8.3.37 syntax checks: all six PHP files passed.
- Moodle coding-standard checks using `moodlehq/moodle-cs` 3.9.2: passed with no reported errors or warnings.
- PHP files use LF line endings, enforced by `.gitattributes`.

These are static code checks, not automated functionality tests. The separate Moodle PHPDoc checker has not been run.

Before marking the release stable:

- Run the separate Moodle PHPDoc checker in a configured Moodle environment. Rerun syntax and coding-standard checks after further PHP changes.
- Verify the following manual checks on each Moodle version advertised as supported, including the currently unverified Moodle 4.4.
- With developer debugging enabled, verify fresh installation, upgrade, saving settings, and uninstall.
- Enable hiding and confirm a public profile's rendered `<title>` omits the name while its heading remains unchanged. Check your own and another user's profile, including guest access where permitted.
- Disable hiding and confirm the original title returns. Check that course profiles and unrelated pages remain unchanged.
- Verify the title in another installed language and with each theme you intend to support.
- Build an installable ZIP containing one top-level `titlehider/` directory, excluding Git metadata, and test installation from that ZIP.

## Release notes

### v1.0.1-rc1

- Corrected the minimum Moodle version from 4.3 to 4.4.
- Clarified the disabled default, configuration label, installation path, and privacy limitations.
- Documented reported manual testing on Moodle 4.5 and the remaining release validation.

## Support and contributions

Report reproducible bugs and feature requests in [GitHub Issues](https://github.com/EnvyPhD/moodle-local_titlehider/issues). Include the plugin version, Moodle version, PHP version, theme, and reproduction steps. Do not include real user names, credentials, or other sensitive data.

Contributions are welcome through [GitHub pull requests](https://github.com/EnvyPhD/moodle-local_titlehider/pulls). Keep changes compatible with the declared Moodle versions and describe how changes were validated.

## License

This plugin is licensed under the [GNU GPL v3 or later](http://www.gnu.org/copyleft/gpl.html).
