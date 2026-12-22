# Upavadi TNG Add-on Overlay

This repository contains the Upavadi site's custom files and changes for **TNG (The Next Generation of Genealogy Sitebuilding) v14.0.6**. It is an overlay for an existing TNG installation, not a complete copy of TNG. It supports the site's move from WordPress by providing a custom homepage, navigation, footer, events display, privacy page and article links.

## Main folders

- `add_ons/` — custom event and surname pages, menu configuration, privacy page, story images and detailed implementation notes.
- `articles/` — article pages and related PDFs.
- `histories/` — family history pages, including the original Gujarati articles.
- `css/` — site and homepage styles.
- `add_ons/site-overrides/` — snapshots of the customized root `index.php`, `footer.php` and `topmenu-2.php` for restoration.

## Install or update

1. Back up the current TNG site before copying files.
2. Copy the needed files and folders from this repository into the matching paths in the TNG installation. The root `index.php`, `footer.php` and `topmenu-2.php` are site overrides; review local edits before replacing them.
3. In TNG's custom header setting, select `topmenu-2.php`. Select `footer.php` as the custom footer, or set `$customheader` and `$customfooter` in `config.php`.
4. The mobile Articles and Anniversaries links use a small integration in TNG's `genlib.php`. Review the instructions in [`add_ons/readme.md`](add_ons/readme.md), especially after upgrading TNG.
5. Check the site while logged out and logged in, including privacy behavior and menu links.

## Restore the customized root files

From the repository root in PowerShell, copy any desired snapshot back to the TNG root:

```powershell
Copy-Item .\add_ons\site-overrides\index.php .\index.php -Force
Copy-Item .\add_ons\site-overrides\footer.php .\footer.php -Force
Copy-Item .\add_ons\site-overrides\topmenu-2.php .\topmenu-2.php -Force
```

The snapshots are point-in-time copies. Refresh them whenever the active root files change. Review any local changes before restoring over an existing file.

## More detail

See [`add_ons/readme.md`](add_ons/readme.md) for the add-on file descriptions, mobile-menu integration and maintenance notes.
