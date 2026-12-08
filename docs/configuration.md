---
title: Configuration
editLink: true
---

## Automatic updates
Automatically download a newer Oh My PMMP release from the Poggit Archive when one is available. This setting only updates Oh My PMMP when it is installed as a `.phar`; source-directory installs keep the manual update notice. The update takes effect after the next server restart. Automatic updates are disabled by default.
```yaml
autoUpdate: false
```

## Language
Set `language` to `en_US` for English or `vi_VN` for Vietnamese. See the [language files](https://github.com/thebigcrafter/oh-my-pmmp/tree/main/resources/lang) for the available translations. Restart the server after changing this setting.
```yaml
language: en_US
```

## Plugins per page
Limit the numbers of plugins that `list` commands can show for each page.
```yaml
pluginsPerPage: 10
```

## Skip incompatible plugins
Plugins with API versions incompatible with this server will not be cached. This can save server memory.
```yaml
skipIncompatiblePlugins: true # Skip caching plugins with incompatible API versions
```
