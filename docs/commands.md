---
title: Commands
editLink: true
---

# Commands

### `omp`

- Oh My PMMP provides omp commands to manage plugins from the archived Poggit release catalog. The catalog contains historical approved releases and is not a live registry.
- To run a subcommand, a player needs `oh-my-pmmp.cmds` and the permission listed for that subcommand.

#### Usage

Running `/omp` as a player opens the plugin browser. Running it from the console prints the usage message.

```bash
omp
```

#### Commands and permissions

| Permission | Command / aliases | Description |
|---|---|---|
| `oh-my-pmmp.version` | `version, v, -v, --version` | Print Oh My PMMP and PHP versions. |
| `oh-my-pmmp.remove` | `remove, r, -r, --remove` | Remove a plugin. |
| `oh-my-pmmp.install` | `install, i, -i, --install` | Install a plugin with a specified version or leave it empty to install the latest one. |
| `oh-my-pmmp.update` | `update, ud, -ud, --update` | Refresh cached Poggit Archive data. |
| `oh-my-pmmp.list` | `list, l, -l, --list` | List plugins available in the archive. |
| `oh-my-pmmp.list` | `installed, il` | List installed plugins and show any newer compatible archive versions. |
| `oh-my-pmmp.show` | `show, s, -s, --show` | Get plugin details, including its name, version, API support, and dependencies. |
| `oh-my-pmmp.extract` | `extract, e, -e, --extract` | Extract a plugin from its Phar archive. |
| `oh-my-pmmp.enable` | `enable` | Enable a disabled plugin |
| `oh-my-pmmp.disable` | `disable` | Disable a plugin |
| `oh-my-pmmp.upgrade` | `upgrade, u, -u, --upgrade` | Upgrade a plugin to the latest compatible version. |
