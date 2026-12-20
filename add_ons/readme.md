# Upavadi TNG site changes

## Purpose

The site is moving from WordPress to TNG (The Next Generation of Genealogy Sitebuilding) as its main platform. TNG stores the family tree in MySQL and uses PHP to present the data, manage accounts and apply privacy settings. The homepage, navigation, footer and supporting pages are being recreated within the TNG site.

The aim is to keep family history, articles, photographs and account access in one application, with private information about living people controlled by TNG permissions.

## Added and supporting files

| File or folder | Purpose |
| --- | --- |
| `add_ons/gone2.php` | Supplies the homepage “On This Day” events, with birth and death details for deceased relatives. |
| `add_ons/y_today_3.php` | Full Family Events page. Groups events into earlier this month, today and coming up; logged-out visitors see aggregate counts for events involving living people. |
| `add_ons/surnames-top10.php` | Provides the homepage’s top-surname list and chip display. |
| `add_ons/privacy-policy.php` | Displays the site's privacy notice. |
| `add_ons/stories-images/` | Images used by the homepage Stories & Articles cards. |
| `add_ons/custom-menu/coremenu_items.php` | Holds links for Articles and Anniversaries in the mobile hamburger menu. It requires a small include in TNG's `genlib.php` to run. |
| `add_ons/custom-menu/topmenu-json1.json` | Defines custom desktop menu items and visibility settings. |
| `add_ons/custom-menu/topmenu-menu.css` | Styles the custom desktop menu. |
| `articles/Diwan-of-Gondal-by-Rajendra-Dave-English.pdf` | English translation associated with the Pranshanker Joshi story. |
| `articles/Gandhiji's Classmate-by-Padmanabh-English.pdf` | English translation by Padmanabh Joshi. |
| `articles/Gandhiji's Classmate-rajendra-and-Padmanabh-English.pdf` | Combined English translation by Rajendra Dave and Padmanabh Joshi, linked from the homepage story card. |
| `articles/Our-Bapuji-Jatashanker-Upadhyaya-English.pdf` | English extract about Jatashanker (“Bapuji”) Upadhyaya, linked from the fourth homepage story card. |

The Gujarati source articles are served from `histories/Pranshankar_B.Joshi_1.php` (Rajendra Dave) and `histories/Pranshankar_B.Joshi_2.php` (Padmanabh Joshi).

## Updated project files

| File | Purpose of changes |
| --- | --- |
| `index.php` | Reworks the homepage: welcome and access panels, elder cards, On This Day, Random Photo, Top Surnames and four Stories & Articles cards. The Gandhi story includes links to the English translations and Gujarati sources. |
| `footer.php` | Provides the custom site footer and useful links, including the privacy notice. Select it through the TNG custom-footer setting. |
| `css/TngHomePage.css` | Holds homepage, events, story, footer and privacy-page styling. Mobile-specific rules in `css/tngmobile.css` are not to be edited for these changes. |
| `add_ons/gone2.php` | Changes the homepage event table into horizontal event rows. |
| `add_ons/y_today_3.php` | Adds full-width event rows, date grouping and logged-out aggregation for living-person events. |
| `add_ons/custom-menu/topmenu-json1.json` | Adds and updates desktop menu links. |
| `.gitignore` | Allows the custom `footer.php` to be included in Git. |

## TNG core integration

The custom mobile menu add-on is not self-installing. To expose Articles and Anniversaries in the hamburger menu, add its menu lines in the mobile core-menu construction in `genlib.php`, near the point where the core menu list is built. Back up the TNG core file before editing it and recheck this integration after a TNG upgrade, because an upgrade may replace `genlib.php`.

The mobile menu lines are currently kept in `add_ons/custom-menu/coremenu_items.php` as a reference. Before including this file directly from `genlib.php`, remove its standalone HTML wrappers and confirm the Anniversaries URL. The core menu lines should use this shape:

```php
$menu .= "<li><a href=\"{$tngdomain}/articles/articles-list.php\" class=\"mobileicon\" onclick=\"showSubMenu()\">Articles</a></li>\n";
$menu .= "<li><a href=\"{$tngdomain}/anniversaries.php\" class=\"mobileicon\" onclick=\"showSubMenu()\">Anniversaries</a></li>\n";
```

The custom desktop menu is configured separately using `add_ons/custom-menu/topmenu-json1.json` and `add_ons/custom-menu/topmenu-menu.css`.

`topmenu-2.php` is also listed as a manually updated core navigation file. Confirm its current changes against the installed TNG version when deploying.

Core-file changes and deployment are managed manually. Do not overwrite local TNG core files without reviewing the changes against the installed TNG version.

## Notes

- Sample dates and relationships in design-review documents are placeholders; use the site's real data and privacy rules.
- Keep details about living people behind the relevant account permissions.
- Add future homepage story details and links to `index.php`, and place their images in `add_ons/stories-images/`.
