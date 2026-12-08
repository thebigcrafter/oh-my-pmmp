---
title: Docs with VitePress
editLink: true
---

## Automatic updates
Automatically download a newer Oh My PMMP release from the Poggit Archive when one is available. This setting only updates Oh My PMMP when it is installed as a `.phar`; source-directory installs keep the manual update notice. The update takes effect after the next server restart. Automatic updates are disabled by default.
```yaml
autoUpdate: false
```

## Language
Set `language` to `en_US` for English or `vi_VN` for Vietnamese. See the [language files](https://github.com/thebigcrafter/oh-my-pmmp/tree/main/resources/lang) for the available translations.
```yaml
language: en_US
```

## Plugins per page
Limit the numbers of plugins that `list` commands can show for each page.
```yaml
pluginsPerPage: 10
```

## Skip incompatible plugins
Outdated plugins will not be stored in the cache memory (a.k.a. RAM). This can save your server memory.
```yaml
skipIncompatiblePlugins: true # It will skip caching outdated API plugins if it is set to true
```
