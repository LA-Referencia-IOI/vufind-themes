"""Check the four Uruguay records on the local VuFind instance."""
import re
from urllib.request import urlopen

records = {
    'df19b5343c6c6eabb528f54e1ff24f7a': ('high', 'medium'),
    '00a025b65fc1e4f891171fca1c76918c': ('medium', 'low'),
    '000f0d015e9ed63dc21bf3363c84ca94': ('high', 'medium'),
    '006aa96bda58db402e14d41c5a5cdd05': ('high', 'high'),
}
for lang, title in [('es', 'Metadatos enriquecidos'), ('en', 'Enriched metadata'),
                    ('pt-br', 'Metadados enriquecidos')]:
    for key, levels in records.items():
        url = f'http://localhost:8181/Record/UY_{key}?lng={lang}'
        with urlopen(url, timeout=15) as response:
            html = response.read().decode()
        sheet, sidebar = html.split('<article class="lr-sheet">')[1].split('</article>', 1)
        assert title in sheet and '/Content/ford' in sheet and 'LREnrich::' not in sheet, url
        assert 'id="usage-stats"' in sidebar and 'usage-stats' not in sheet, url
        assert tuple(re.findall(r'class="lr-score lr-(\w+)"', sheet)) == levels, url
        if key.startswith('df19'):
            assert 'CC BY 4.0' in sheet and 'Handle' in sheet and 'lr-abstract' in sheet
            assert ('67.84%' if lang == 'en' else '67,84 %') in sheet
        if key.startswith('006a'):
            assert 'https://doi.org/10.22187/rfd2022n53a10' in sheet
        print(lang, key[:6], *levels)
