# Acceptance and test evidence

## Colombia 4201

Local Docker verification used two real records from snapshot 4201. The test applied the crosswalk to their published XOAI samples and sent those documents to a local Solr core. It covered a sample of the network.

| Record | Publication threshold | Expected result |
|---|---|---|
| `oai:repositorio.unal.edu.co:unal/58686` | 0.30 | ODS-04 at 81.15% and ODS-16 at 38.05% |
| Same record | 0.40 | Only ODS-04 at 81.15% |
| `oai:repository.urosario.edu.co:10336/32651` | 0.30 | No SDG row. FORD and CC BY-NC-ND 2.5 Colombia remain visible. |

At 0.30, filter the sample to Colombia. Each goal counts one document. Select goal 16 and check that only the first record remains. Open that record and follow the goal 4 link back to search. Confirm that the active filter uses a translated name and the query uses `prd_ods_str_mv` with the stable code. Repeat the label and percentage checks in Spanish, English and Portuguese. Verify that neither the codes nor the scores have been added to the original subjects or general search text.

The auxiliary `prd_ods_prob_str_mv` field pairs each code and score within one string. Reverse the pair order in the driver test and confirm that scores stay with the same codes. Remove a pair to check the label-only fallback. The record displays model scores as percentages without applying FORD confidence bands.

## Repeatable checks

Set CODE to the absolute path of the companion vufind checkout and THEME to the absolute path of this repository. See [runtime setup](README.md). The driver test runs on patched checkouts without a database or network. It checks catalog parity, FORD labels, independent predictions, default and custom thresholds, invalid values and the absence of enrichment data.

```sh
php "$THEME/tests/enrichments/driver.php" "$CODE" "$THEME"
```

The two optional Python 3 checks below use the standard library and read from localhost port 8181. Run them with assertions enabled only if the original 26-record Uruguay test core is available. The archive excludes the index and its records. For a different staging data set, use the manual cases below and substitute known IDs and expected counts. A changed count alone does not establish a regression.

```sh
python3 "$THEME/tests/enrichments/check-results.py" "$THEME"
python3 "$THEME/tests/enrichments/check-records.py"
```

## Manual release checklist

- [ ] Start in a fresh tab without a saved preference. A Solr list opens in Bibliographic mode. Switch to Compact, move to page two via AJAX, apply and remove a facet, and confirm the selection persists. Switch back. The session key is `lr.results.mode`.
- [ ] Check one long title, one missing abstract, a record with more than three authors and an unenriched document. Expand authors and the abstract. Verify repository URLs, favorites, citation, export and record navigation. Check that the library's other record types still open.
- [ ] Combine two licenses in the same facet and then an area. Check OR within the license facet and AND across fields. Remove each filter separately. Test the histogram, manual years, sort, limits, a zero-result query and an existing saved search.
- [ ] Search inside an institution facet with more than six values. Try an unaccented query. Open each information button independently of facet collapse. Check keyboard navigation and the mobile sidebar, including closing it and restoring focus.
- [ ] In Spanish, English and Brazilian Portuguese, verify headings, active filters, license guide, FORD labels, confidence explanation and /Content/ford. Check for raw translation keys. The external metrics widget retains its existing language.
- [ ] Verify desktop record titles up to 21 px and mobile titles down to 18 px. Search titles are 16 px in Bibliographic and 15 px in Compact on desktop. The usage widget remains outside the bibliographic article. Check that its placement follows the site's sidebar setting.
- [ ] Confirm an independent predicted area and discipline can disagree. Summary rows show the predicted area without numeric confidence. The record displays separate levels. Verify the discipline facet remains disabled in the default configuration.
- [ ] Run the project's usual CI and measure search latency on representative broad and narrow queries, especially when enabling topic_facet. Check the browser console, asset responses and PHP logs before approval.

## Recorded checks on 13 December 2026

Both patches passed preflight and applied with Git's index on clean clones at the two documented bases. All 23 files matched the development sources byte for byte. The standalone PHP check passed against the patched clones. Both HTTP scripts passed against local Docker. These checks are independent of the maintainers' full CI.

| Source | Case | Observed |
|---|---|---|
| Local Docker | Uruguay, then CC BY, then Social sciences, then 2022 | 26 → 9 → 4 → 1 |
| Local Docker | CC BY or CC BY-NC | 12 |
| Local Docker | Four named records across three locales | 12 checks passed |
| Public Buscador | Uruguay | 30,820 |
| Public Buscador | Uruguay, CC BY and Medical and health sciences | 1,308 in each locale |

The local sample contains two abstracts. Its topic_facet was populated from original topics for 23 documents in the isolated test core. This was fixture preparation only. The public counts are historical observations from a different index.

| Uruguay record | What to inspect |
|---|---|
| `UY_df19b5343c6c6eabb528f54e1ff24f7a` | Area 67.84%, field 43.05%, Handle, abstract and CC BY |
| `UY_00a025b65fc1e4f891171fca1c76918c` | Medium area and low field |
| `UY_000f0d015e9ed63dc21bf3363c84ca94` | Long thesis title and expandable subjects |
| `UY_006aa96bda58db402e14d41c5a5cdd05` | DOI, high area and field, 2022 filter |

## Visual references from local Docker

[Bibliographic](screenshots/results-en.jpg) · [Compact](screenshots/compact-en.jpg) · [Facets](screenshots/facets-en.jpg) · [Record](screenshots/record-en.jpg) · [Methodology](screenshots/methodology-en.jpg) · [Mobile record](screenshots/record-mobile.jpg) · [Mobile filters](screenshots/facets-mobile.jpg)
