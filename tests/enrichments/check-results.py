"""Integration checks for the local VuFind search with the isolated UY sample."""
from html import unescape
from pathlib import Path
import re
import sys
from urllib.parse import urlencode
from urllib.request import urlopen


def search(lang, filters=(), **params):
    params.update(lng=lang, type='AllFields', lookfor='')
    params['filter[]'] = ['network_name_str:"Uruguay"', *filters]
    url = 'http://localhost:8181/Search/Results?' + urlencode(params, doseq=True)
    with urlopen(url, timeout=15) as page:
        html = page.read().decode()
    assert not re.search(r'<b>(Warning|Notice|Fatal error|Deprecated)</b>', html), url
    assert 'lr-results.js' in html and 'lr-results.css' in html
    total = int(re.search('data-record-total="([0-9]+)"', html)[1])
    assert html.count('class="lr-row"') == min(total, 10)
    return total, html


if len(sys.argv) != 2:
    sys.exit("Usage: python3 check-results.py THEMES_ROOT")

for lang in ['es', 'en', 'pt-br']:
    labels = dict(re.findall(r'^([a-z_]+) = "(.*)"',
                             (Path(sys.argv[1]) / 'local/languages/LREnrich' / (lang + '.ini')).read_text(), re.M))
    total, html = search(lang)
    assert total == 26 and 'data-lr-mode="bibliographic" aria-pressed="true"' in html
    assert 'data-lr-mode="compact" aria-pressed="false"' in html
    for key in ['bibliographic','compact','filters','predicted','visit','year','apply','find','save','area']:
        assert labels[key] in unescape(html), (lang, key)
    for field in ['instname_str','author_facet','topic_facet','reponame_str','format',
                  'language','publishDate','prd_ford_area_str_mv','enr_license_l1_str_mv']:
        assert 'id="side-panel-' + field + '"' in html, field
    assert 'lr-chart' in html and 'id="side-panel-prd_ford_field_str_mv"' not in html
    assert 'class="lr-score' not in html and 'class="lr-prediction"' in html
    license_filter = ['~enr_license_l1_str_mv:"CC_BY"']
    both = [*license_filter, '~prd_ford_area_str_mv:"5"']
    total, html = search(lang, license_filter)
    assert total == 9 and labels['see_summary'] in html and labels['read_more'] in html
    assert search(lang, [*license_filter, '~enr_license_l1_str_mv:"CC_BY_NC"'])[0] == 12
    assert search(lang, both)[0] == 4
    total, html = search(lang, both, **{'numericrange[]': 'publishDate',
                                        'publishDatefrom': 2022, 'publishDateto': 2022})
    assert total == 1 and 'UY_006aa96bda58db402e14d41c5a5cdd05' in html
    assert search(lang, ['~topic_facet:"Conexinas"'])[0] >= 1
    print(lang, 'OK: views, translations, 26 -> 9 -> 4 -> 1, OR, topic')
