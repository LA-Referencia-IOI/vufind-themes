<?php
// Isolated rendering test. No network, framework boot or production credentials.
namespace VuFind\RecordDriver {
    class SolrDefault {
        public function __construct(protected array $fields) {}
    }
}
namespace {
if ($argc !== 3) {
    fwrite(STDERR, "Usage: php driver.php VUFIND_ROOT THEMES_ROOT\n");
    exit(2);
}
[$script, $code, $themes] = $argv;
require $code . '/module/LAReferencia/src/LAReferencia/RecordDriver/LAReferenciaSolrDefault.php';
use LAReferencia\RecordDriver\LAReferenciaSolrDefault as Driver;
function check($ok, $message) {
    if (!$ok) throw new Exception($message);
}
class View {
    public $Results, $LRRecord;
    function layout() {return $this;}
    public $driver;
    public $lang;
    function config() {return $this;}
    function get($name) {return $this;}
    function url($route, $params = []) {return $route === 'content-page' ? '/Content/' . $params['page'] : '/Search/Results';}
    function escapeHtml($s) {return htmlspecialchars($s);}
    function escapeHtmlAttr($s) {return htmlspecialchars($s);}
    function transEsc($s, $tokens, $default) {
        return htmlspecialchars($this->lang[explode('::',$s)[1]] ?? $default);
    }
    function render() {
        ob_start();
        global $themes;
        include $themes . '/themes/la-referencia/templates/RecordDriver/DefaultRecord/enrichments.phtml';
        return trim(ob_get_clean());
    }
}
$ini=parse_ini_file($themes . '/local/config/vufind/facets.ini',true,INI_SCANNER_RAW);
$base=$ini['Results'];
check(isset($base['prd_ford_area_str_mv'],$base['enr_license_l1_str_mv']) && !isset($base['prd_ford_field_str_mv']), 'facet defaults');
$uy=[
 'prd_ford_area_str_mv'=>['3'],'enr_ford_area_str_mv'=>['1'],'prd_ford_field_str_mv'=>['1.6'],
 'prd_ford_area_prob_f'=>0.6784,'prd_ford_area_adv_f'=>0.3689,
 'prd_ford_field_prob_f'=>0.4305,'prd_ford_field_adv_f'=>0.0979,
 'enr_license_l1_str_mv'=>['CC_BY'],'enr_license_l2_str_mv'=>['CC_BY_4.0_INTERNATIONAL'],
 'enr_jurisdiction_str_mv'=>['international']
];
foreach (['es','en','pt-br','pt'] as $locale) {
    $v=new View();
    $v->lang=parse_ini_file("$themes/local/languages/LREnrich/$locale.ini",false,INI_SCANNER_RAW);
    $keys ??= array_keys($v->lang);
    check(array_keys($v->lang)===$keys && count($keys)>=85,'translation parity');
    foreach ([7,11,5,5,9,5] as $i=>$count) {
        for ($j=1;$j<=$count;$j++) check(!empty($v->lang[($i+1).'.'.$j]),'missing field');
    }
    $v->Results=(object)$base;
    $v->driver=new Driver([]);
    check($v->render()==='', 'empty');
    $v->driver=new Driver($uy);
    check(!str_contains($v->render(), 'id="lr-field"'), 'legacy visibility');
    $v->LRRecord = (object)['show_field' => true];
    $html = $v->render();
    foreach ([$v->lang['3'], $v->lang['1.6'], '/Content/ford', 'CC BY 4.0',
              $v->lang['international'], 'lr-score lr-high', 'lr-score lr-medium',
              '67,84', '43,05'] as $s) check(str_contains($html, $s), $s);
    $v->LRRecord = (object)['medium_min'=>.45, 'high_above'=>.70, 'show_field'=>true];
    $html = $v->render();
    check(str_contains($html, 'lr-score lr-medium') && str_contains($html, 'lr-score lr-low'), 'custom');
    $v->driver = new Driver(['prd_ford_field_str_mv'=>['1.6'], 'prd_ford_field_prob_f'=>'invalid']);
    check(!str_contains($v->render(), 'lr-score'), 'invalid score');
    $v->driver = new Driver(['enr_ford_area_str_mv'=>['1']]);
    check($v->render() === '', 'derived area');
}
$defaults = Driver::lrThresholds(.7, .3);
check($defaults === [.3, .6], 'invalid thresholds');
foreach ([[null,null],[-1,null],[NAN,null],[1.01,null],[0,'low'],[.2999,'low'],
          [.3,'medium'],[.6,'medium'],[.6001,'high'],[1,'high']] as [$score,$level]) {
    check(Driver::lrLevel($score,$defaults) === $level, 'boundary');
}
echo "OK: translations, rendering, settings and boundaries\n";
}
