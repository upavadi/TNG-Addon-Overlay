# Upavadi TNG site changes

**TNG version:** 14.0.6 installed

## Purpose

The site is moving from WordPress to TNG (The Next Generation of Genealogy Sitebuilding) as its main platform. This project is running TNG v14.0.6. TNG stores the family tree in MySQL and uses PHP to present the data, manage accounts and apply privacy settings. The homepage, navigation, footer and supporting pages are being recreated within the TNG site.

The aim is to keep family history, articles, photographs and account access in one application, with private information about living people controlled by TNG permissions.

## Added and supporting files

| File or folder | Purpose |
| --- | --- |
| `add_ons/gone2.php` | Supplies the homepage “On This Day” events, with birth and death details for deceased relatives. |
| `add_ons/y_today_3.php` | Full Family Events page. Groups events into earlier this month, today and coming up; logged-out visitors see aggregate counts for events involving living people. |
| `add_ons/surnames-top10.php` | Provides the homepage’s top-surname list and chip display. |
| `add_ons/privacy-policy.php` | Displays the site's privacy notice. |
| `add_ons/stories-images/` | Images used by the homepage Stories & Articles cards. |
| `add_ons/custom-menu/coremenu_items.php` | Adds Articles and Anniversaries links to the mobile hamburger menu. It is included by `genlib.php` inside `tng_mobileicons()`. |
| `add_ons/custom-menu/topmenu-json1.json` | Defines custom desktop menu items and visibility settings. |
| `add_ons/custom-menu/topmenu-menu.css` | Styles the custom desktop menu. |
| `add_ons/site-overrides/` | Snapshots of the active root `index.php`, `footer.php` and `topmenu-2.php`, kept for manual restoration. Refresh these copies when the active files change. |
| `articles/Diwan-of-Gondal-by-Rajendra-Dave-English.pdf` | English translation associated with the Pranshanker Joshi story. |
| `articles/Gandhiji's Classmate-by-Padmanabh-English.pdf` | English translation by Padmanabh Joshi. |
| `articles/Gandhiji's Classmate-rajendra-and-Padmanabh-English.pdf` | Combined English translation by Rajendra Dave and Padmanabh Joshi, linked from the homepage story card. |
| `articles/Our-Bapuji-Jatashanker-Upadhyaya-English.pdf` | English extract about Jatashanker (“Bapuji”) Upadhyaya, linked from the fourth homepage story card. |

The Gujarati source articles are served from `histories/Pranshankar_B.Joshi_1.php` (Rajendra Dave) and `histories/Pranshankar_B.Joshi_2.php` (Padmanabh Joshi).

## Updated project files

| File | Purpose of changes |
| --- | --- |
| `index.php` | Reworks the homepage: welcome and access panels, elder cards, On This Day, Random Photo, Top Surnames and four Stories & Articles cards. The Gandhi story includes links to the English translations and Gujarati sources. |
| `footer.php` | Provides the custom site footer and useful links, including the privacy notice. |
| `topmenu-2.php` | Custom header selected in Setup → Paths and Folders → Site Design and Definition → Custom Header. It can also be selected through `$customheader` in `config.php`. |
| `css/TngHomePage.css` | Holds homepage, events, story, footer and privacy-page styling. Mobile-specific rules in `css/tngmobile.css` are not to be edited for these changes. |
| `add_ons/gone2.php` | Changes the homepage event table into horizontal event rows. |
| `add_ons/y_today_3.php` | Adds full-width event rows, date grouping and logged-out aggregation for living-person events. |
| `add_ons/custom-menu/topmenu-json1.json` | Adds and updates desktop menu links. |
| `.gitignore` | Allows the custom `footer.php` to be included in Git. |

## TNG core integration

The mobile menu additions are kept in `add_ons/custom-menu/coremenu_items.php`. This file contains only two PHP statements that append links to the `$menu` string:

```php
$menu .= "<li><a href=\"{$tngdomain}/articles/articles-list.php\" class=\"mobileicon\" onclick=\"showSubMenu()\">Articles</a></li>\n";
$menu .= "<li><a href=\"{$tngdomain}/anniversaries.php\" class=\"mobileicon\" onclick=\"showSubMenu()\">Anniversaries</a></li>\n";
```

In TNG v14.0.6, `genlib.php` calls this file from `tng_mobileicons()`. The include is placed after the standard left-side menu links and before the right-side links are appended. The function declares `$tngdomain` as a global, so the included file can use it to build the URLs. Keep the include when updating TNG and check it after an upgrade, because an upgrade may replace `genlib.php`.

The custom desktop menu is configured separately using `add_ons/custom-menu/topmenu-json1.json` and `add_ons/custom-menu/topmenu-menu.css`.

The selected header file is `topmenu-2.php`, configured as described above. It is a custom site file, not a TNG core patch.

## Restoring the root site files

The working copies in the site root are `index.php`, `footer.php` and `topmenu-2.php`. Matching snapshots are stored in `add_ons/site-overrides/` so they are easy to find and restore. To restore one, copy the matching snapshot back to the site root. When changing a working file, refresh its snapshot as well. These are site overrides; they are not stock TNG core files.

The mobile-menu hook in `genlib.php` is the project's one required TNG core integration. Review it against the installed TNG version before replacing or upgrading that file.

## Notes

- Keep details about living people behind the relevant account permissions.
- Add future homepage story details and links to `index.php`, and place their images in `add_ons/stories-images/`.
