

This repository contains **VuFind theme templates** developed and maintained by **LA Referencia**.

Each VuFind theme is stored in its own directory under `themes/` and can be used as a starting point for test, staging, or production VuFind deployments aligned with LA Referencia’s visual identity and functional needs.


## Purpose

The purpose of this repository is to:

- Provide reusable **VuFind themes** aligned with LA Referencia.
    
- Support consistent branding and user experience across VuFind-based portals.
    
- Serve as a reference for VuFind theming and UI customization.
    
- Enable rapid setup of VuFind instances for development and testing.
    

---

## Repository Layout

```
themes/
  ├── theme-name-1/
  ├── theme-name-2/
  └── ...
```

Each directory under `themes/` corresponds to one VuFind theme.

---

## Requirements

- VuFind (recent stable versions)
    
- A working VuFind installation (including Solr)
    
- PHP and web server as required by VuFind
    

---

## Basic Usage

1. Clone the repository:
    

```
git clone https://github.com/lareferencia/vufind-themes.git
```

2. Copy or link the desired theme into your VuFind installation:
    

```
ln -s /path/to/vufind-themes/themes/<theme-name> /path/to/vufind/themes/<theme-name>
```

3. Enable the theme in VuFind configuration:
    

```
[Site]
theme = <theme-name>
```

4. Clear VuFind caches after enabling or updating a theme.



## License

This repository is licensed under the **GNU Affero General Public License v3.0 (AGPL-3.0)**.

If you modify and run this software as part of a network-accessible service, you must make the complete corresponding source code of your modifications available under the same license.

See the `LICENSE` file for the full license text.



## LA Referencia search and bibliographic records

See the [integration guide](docs/enrichments/README.md) for the application dependency, asset installation, facet configuration, FORD data contract and release procedure. The [acceptance plan](docs/enrichments/ACCEPTANCE.md) includes test commands and screenshots.
