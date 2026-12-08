---
title: Configuration
editLink: true
---

Oh My PMMP 3.0.0 is the final release. The project is end of life.

## Automatic updates
The update checker reads the archived Poggit release catalog. That catalog does not contain the final GitHub release, so older installations must be updated manually from the [3.0.0 release](https://github.com/thebigcrafter/oh-my-pmmp/releases/tag/3.0.0). This setting only downloads a newer compatible catalog release when Oh My PMMP is installed as a `.phar`. Source-directory installs show a manual update notice. Automatic updates are disabled by default.
```yaml
autoUpdate: false
```

## Language
Set `language` to `en_US` for English or `vi_VN` for Vietnamese. See the [language files](https://github.com/thebigcrafter/oh-my-pmmp/tree/main/resources/lang) for the available translations.
```yaml
language: en_US
```

## Plugins per page
Set the maximum number of archived plugins shown on each `list` page.
```yaml
pluginsPerPage: 10
```

## Skip incompatible plugins
Skip catalog releases that do not support the server's PocketMine-MP API. Disabling this setting also lists incompatible releases; Oh My PMMP still blocks their installation.
```yaml
skipIncompatiblePlugins: true
```
