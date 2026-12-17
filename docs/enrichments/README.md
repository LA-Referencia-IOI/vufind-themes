# Runtime integration · LA Referencia records and search

Use this guide with the [LA Referencia application module](https://github.com/LA-Referencia-IOI/vufind/tree/la-referencia-prd/module/LAReferencia). See the [acceptance plan and visual references](ACCEPTANCE.md). Paths are relative to the indicated repository. Use an isolated staging deployment to check the assembled release.

## Application repository

The change is confined to `module/LAReferencia/src/LAReferencia/RecordDriver/LAReferenciaSolrDefault.php`. The base module already maps the Solr default driver to this class in `module/LAReferencia/config/module.config.php`. Keep that mapping when integrating another branch.

| Entry point | Responsibility |
|---|---|
| `getLrBibliography()` | Collect and deduplicate bibliographic values, authors, identifiers, links, subjects and all usable description paragraphs. Common deposit and committee prefixes are skipped heuristically. |
| `getLrEnrichments($publishField)` | Separate the independent area and field predictions from license and jurisdiction values. Only expose the field when enabled. |
| `lrThresholds($medium, $high)` | Validate the two cutoffs as a pair and supply defaults when invalid. |
| `lrLevel($score, $thresholds)` | Return high, medium, low or no indicator. Zero is a valid score. |

Check that the web process loads LAReferencia via `VUFIND_LOCAL_MODULES`. Preserve the other modules in that environment. The base application's composer.json includes composer.local.json through the Composer merge plugin. Confirm the LAReferencia PSR-4 mapping covers both module/LAReferencia/src/LAReferencia and module/LAReferencia. Run the existing locked dependency build with the repository's approved plugins. If dependencies are already installed, regenerate the autoloader as part of the build and check class resolution from the application root.

```sh
composer dump-autoload
php -r 'require "vendor/autoload.php"; exit(method_exists(\LAReferencia\RecordDriver\LAReferenciaSolrDefault::class, "getLrBibliography") ? 0 : 1);'
```

The autoload check alone cannot confirm the active driver. Verify the rendered record and search markup as well. A missing driver can silently select the legacy layout.

## Sustainable Development Goals

The optional `ods` entry in `getLrEnrichments()` maps each indexed goal code to its score or null. Pair by code regardless of array order. A missing, invalid or conflicting score leaves the label visible without a percentage. The record displays model scores independently of FORD confidence bands. Existing snapshots without SDGs require no changes. To populate scores, reindex XOAI containing both the code and its probability within each occurrence.

### RC7 indexing and rollout

1. Install the companion [record driver](https://github.com/LA-Referencia-IOI/vufind/pull/4). Keep the existing indexed, stored, multi-valued Solr string fields. If the portal restricts returned fields, include both SDG fields listed below.
2. In ImportEnrichments, map producer `ods` and source `dc.subject.ods` to `dc.subject.prd_ods`. The new rule publishes all top-level scalar properties together. Review these properties before publishing. Remove the old per-mapping `property` selector and retain the property inside an optional condition. For example, use `{"property":"probability","operator":"gte","threshold":0.40}` as the condition.
3. For an indexing rollout, validate affected records and index their published XOAI with `vufind5lr`. The crosswalk reads older flat FORD and license qualifiers too. A code-only snapshot cannot recover missing scores by reindexing alone.
4. Merge the facet settings and all four language files below. Refresh configuration and language caches. Verify the [Colombia example](ACCEPTANCE.md#colombia-4201) before enabling the change elsewhere.
5. For a UI rollback, restore the previous theme, facet configuration and translations together, then restore the driver if necessary. Additional Solr fields can remain in place.

## Theme repository

| Files under `themes/la-referencia/` | Review focus |
|---|---|
| `templates/search/results.phtml`, `templates/search/list-list.phtml` | Load list assets for Solr, display the density controls and pass list context during AJAX refreshes. |
| `templates/RecordDriver/DefaultRecord/result-list.phtml`, `lr-result.phtml` in the same folder | Retain native actions and the fallback for collections and other drivers. Render metadata without placeholder covers. |
| `templates/Recommend/SideFacets.phtml`, `templates/Recommend/SideFacets/{range-slider,lr-years}.phtml` | Preserve native facet URLs, translations, active filters, date input and year counts. |
| `templates/record/view.phtml`, `templates/RecordDriver/DefaultRecord/{core,toolbar,bibliography,enrichments}.phtml` | Integrate the toolbar, identifiers, abstract, keywords and enriched metadata. Keep usage metrics in the existing sidebar. |
| `templates/content/ford.phtml` | Serve the localized methodology through the existing /Content/ford route. |
| `css/lr-record.css`, `css/lr-results.css`, `js/lr-record.js`, `js/lr-results.js` | Ship these four files directly. The templates request them through the asset manager. Verify that CSS cleanup or SCSS compilation does not remove them. |

Map the reviewed theme directory into the application at `themes/la-referencia`. Use the release pipeline's existing copy, mount or symlink strategy. In the effective config.ini set `theme = la-referencia` under `[Site]`. Keep each portal's sidebar direction. The public Buscador uses the left sidebar and the local screenshots use the right.

The remaining five theme files live outside the theme directory. A theme-only symlink will miss them. Install the four files under `local/languages/LREnrich/` in `$VUFIND_LOCAL_DIR/languages/LREnrich/` with the exact same capitalization. Keep the separate numeric translation domain. The locales are es, en, pt-br and pt. The final file is `local/config/vufind/facets.ini`. Merge it as described below.

## Effective facet configuration

This theme supplies the versioned theme defaults. For an existing installation, compare those defaults with the effective `$VUFIND_LOCAL_DIR/config/vufind/facets.ini`. Update the tracked template or provisioning source that creates this file. Avoid duplicating sections or replacing site-specific settings. The following excerpt shows the Buscador subset and omits unrelated settings.

```ini
[Results]
network_name_str = Country
format = Format
publishDate = "LREnrich::year"
eu_rights_str_mv = Access
enr_license_l1_str_mv = "LREnrich::license"
enr_rights_statement_str_mv = "LREnrich::rights_statement"
enr_has_copyright_str_mv = "LREnrich::rights_statement"
prd_ford_area_str_mv = "LREnrich::area"
prd_ods_str_mv = "LREnrich::ods"
;prd_ford_field_str_mv = "LREnrich::field"
instname_str = Institution
reponame_str = Repository
language = Language
author_facet = Author
topic_facet = Subject

[SpecialFacets]
numericRange[] = publishDate
dateRange[] = publishDateRange
dateRangeFieldType[publishDateRange] = DateRangeField

[Results_Settings]
facet_limit_by_field[publishDate] = 500
facet_limit_by_field[prd_ods_str_mv] = 17
facet_limit_by_field[prd_ford_field_str_mv] = 50
collapsedFacets = instname_str,reponame_str,language,author_facet,topic_facet
orFacets = network_name_str,format,eu_rights_str_mv,enr_license_l1_str_mv,enr_rights_statement_str_mv,enr_has_copyright_str_mv,prd_ford_area_str_mv,prd_ods_str_mv,instname_str,institution,reponame_str,language,author_facet,topic_facet

[Advanced_Settings]
translated_facets[] = enr_license_l1_str_mv:LREnrich
translated_facets[] = enr_rights_statement_str_mv:LREnrich
translated_facets[] = enr_has_copyright_str_mv:LREnrich
translated_facets[] = prd_ford_area_str_mv:LREnrich
translated_facets[] = prd_ods_str_mv:LREnrich
translated_facets[] = prd_ford_field_str_mv:LREnrich

[LRRecord]
show_field = true
medium_min = 0.30
high_above = 0.60
```

- In Results use publishDate for the histogram. Replace any previous publishDateRange display entry. In SpecialFacets remove the old `dateRange[] = publishDate` entry when adding numericRange. Keep the separate publishDateRange field for existing date-range features. Check advanced searches and saved links.
- Merge orFacets and collapsedFacets with the site's existing lists in Results_Settings. Preserve the separate Advanced_Settings options and existing translated_facets entries. Buscador retains its original country limit and show-more settings. The repository defaults also support institution as a fallback and retain additional library facets.
- Selectors within an OR facet widen the search. Different fields intersect. The text box inside a long facet searches loaded values only. VuFind's full facet list remains available when enabled.
- The histogram groups four-digit years into up to 30 bins from the entire response. A multi-year document can contribute to more than one year. At the configured value limit the chart is suppressed to avoid displaying partial counts. Range input remains available.
- The record can show the predicted discipline while its search facet remains disabled. If show_field is omitted, the template uses the field facet's visibility. The field facet is grouped by the taxonomy, independently of the predicted area.

## Data contract

The portal reads Solr documents. It does not open enrichment SQLite files. Check the target core and a known record before changing indexing. The reference pipeline uses the vufind5lr profile and the biblio core.

| Solr fields | Required behavior for the feature |
|---|---|
| `prd_ods_str_mv` | Multi-valued SDG codes from `ODS-01` to `ODS-17`. Use these codes for filters and translate them with LREnrich. |
| `prd_ods_prob_str_mv` | Stored strings such as `ODS-04&#124;0.81149`. Each string pairs one code with its own model score. |
| `prd_ford_area_str_mv`, `prd_ford_field_str_mv` | Stored FORD codes. Index for filtering and faceting. The driver uses the first code of each prediction. Never substitute the derived enr_ford_area_str_mv. |
| `prd_ford_area_prob_f`, `prd_ford_field_prob_f` | Stored single numeric scores in [0,1]. Each controls its own displayed indicator. |
| `prd_ford_area_adv_f`, `prd_ford_field_adv_f` | Single numeric margins retained for technical use. The UI does not use them to classify confidence. |
| `enr_license_l1_str_mv`, `enr_license_l2_str_mv`, `enr_jurisdiction_str_mv`, `enr_copyright_str_mv` | Multi-valued strings. L1 drives filtering, L2 supplies more detail. Avoid pairing lists by array position. |
| `publishDate`, `topic_facet`, `instname_str`, `reponame_str`, `author_facet` | Indexed facet sources. Check population as well as schema definitions. Keep model predictions separate from source topics. |

No schema change or reindex is needed when these values are already available. If absent, coordinate with the indexing team before enabling unsupported facets. The patches do not change Solr, XSLT, database schema or harvester profiles.

**Scoring.** Compare unrounded scores. Low is below 0.30, medium includes both 0.30 and 0.60, high is strictly above 0.60. Require 0 < medium_min < high_above < 1. Invalid cutoffs revert together to the defaults. Missing or invalid scores leave the code visible without a badge. Model scores are not calibrated accuracy probabilities. No threshold removes documents. Review the localized methodology when replacing FORD-2026-11.

## Release and rollback

1. Record both immutable revisions, the effective configuration and catalog versions, and the previous release. Check whether other portals consume the same theme branch before promotion. Pin their existing revisions if they are outside the rollout.
2. Build in staging from Git. Verify all four asset URLs return their expected content. Refresh the target instance's configuration and translation caches using the existing release process. Account for PHP opcode caching and static asset caching. Avoid flushing shared services.
3. Run acceptance checks. Compare the effective deployment against the tracked build and reconcile any previous manual changes before replacing them.
4. To roll back, restore the previous matched application and theme builds, catalogs and configuration together. Refresh the same scoped caches and verify search, a record and its sidebar. Revert merged commits using the team's review process if the source change must also be withdrawn.

## Multiple descriptions

Deploy the updated harvester crosswalk in `config/mdfcrosswalks/xoai2vufind5.xsl` and reindex existing records from XOAI to recover descriptions previously omitted. The LR profile inherits this change. Solr still stores one `description` string. The crosswalk removes empty and duplicate values, provenance and common deposit notes, then joins descriptions longest first with one blank line between them. Length does not imply language preference.

The driver preserves paragraph order and falls back to `summary` only if no usable description remains. The theme preserves line breaks in the record, Description tab and bibliographic results. To verify, expand a bilingual abstract with a longer second source value and check that it appears first, followed by a blank line and the shorter text.

## Rights statements and copyright

Reindex existing records with the updated vufind5lr crosswalk. RightsStatements.org codes use `enr_rights_statement_str_mv` for filtering and `enr_rights_statement_l2_str_mv` for versioned details. The Copyright notice option under Rights statement uses `enr_has_copyright_str_mv` with value `copyright_present` whenever an original notice exists in `enr_copyright_str_mv`. Records can match both filters.

The RC7 vufind5lr crosswalk routes RE_ values to separate rights_statement and rights_statement_l2 fields. The driver exposes both independently of copyright and licenses. After reindexing, NO_LICENSE in enr_license_l1_str_mv means that the index found no L1 license, including records awaiting evaluation. Exclude that marker from license coverage counts. Refresh the LREnrich language cache after installing the updated files.

The sidebar groups both fields under Rights statement even when only generic notices exist. Selecting a notice and a RightsStatements.org code requires both conditions. License remains a separate panel. Sites already indexing both fields can deploy this layout by updating the template, facet settings and translations and refreshing configuration and language caches.
