## 3.0.0 — Final release (end of life)

This is the final release of Oh My PMMP. The project is now end of life and will not receive further updates.

### Compatibility

* PHP 8.2
* PocketMine-MP 5.0.0 through 5.44.3 (API minimum: 5.0.0)

### Fixes

* Validate plugin names before building filesystem paths.
* Preserve installed plugins when an upgrade download or replacement fails.
* Respect all compatible API ranges recorded by Poggit Archive.
* Avoid selecting API-incompatible releases during automatic updates.
* Keep existing locale overrides while adding new translation keys.
* Correct command feedback, catalog pagination, and release version ordering.

## [2023.12.1](https://github.com/thebigcrafter/oh-my-pmmp/compare/2023.12...2023.12.1)

### Enhancements

* Add `upgrade` command
