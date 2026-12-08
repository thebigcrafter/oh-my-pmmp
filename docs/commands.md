---
title: Commands
editLink: true
---

# Commands

### `omp`

- Oh My PMMP provides omp commands to manage plugins from the archived Poggit release catalog. The catalog contains historical approved releases and is not a live registry.
- To use all commands of Oh My PMMP, use `oh-my-pmmp.cmds` permission.

#### Usage

```bash
omp
```

#### Options

| Permission | Options |  |
|---|---|---|
| `oh-my-pmmp.help` | `help, h, -h, --help` | List available commands. |
| `oh-my-pmmp.version` | `version, v, -v, --version` | Print plugin version. |
| `oh-my-pmmp.install` | `install, i, -i, --install` | Install a specified version or the latest compatible version in the archive. |
| `oh-my-pmmp.upgrade` | `upgrade, u, -u, --upgrade` | Upgrade an installed plugin to the latest compatible archive version. |
| `oh-my-pmmp.remove` | `remove, r, -r, --remove` | Remove a plugin. |
| `oh-my-pmmp.update` | `update` | Update cached data. |
| `oh-my-pmmp.list` | `list, l, -l, --list` | List plugins available in the archive. |
| `oh-my-pmmp.list` | `installed, il` | List installed plugins and show any newer compatible archive versions. |
| `oh-my-pmmp.show` | `show, s, -s, --show` | Get details about a plugin (name, version, api, depends, etc.). |
| `oh-my-pmmp.extract` | `extract, e, -e, --extract` | Extract a plugin PHAR into a folder. |
| `oh-my-pmmp.enable` | `enable` | Enable a disabled plugin. |
| `oh-my-pmmp.disable` | `disable` | Disable a plugin. |
