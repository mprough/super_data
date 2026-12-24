<?php
// Independent CLI check for the product loop in both editions.
define('TABLE_PRODUCTS', 'products');
define('TABLE_PRODUCTS_DESCRIPTION', 'products_description');
define('HTTP_SERVER', 'http://example.test');
define('DIR_WS_CATALOG', '/');
define('DIR_WS_IMAGES', 'images/');
$_SESSION['languages_id'] = 6;
$_GET['cPath'] = '1_4';
function zen_get_info_page($id) { return 'product_info'; }
function zen_href_link($page, $args) { return $args; }
function sdata_set_listItem($pos, $url, $name, $image) { return [$pos, $name]; }
$db = new class {
    public function Execute($sql) {
        if (strpos($sql, 'pd.language_id = 6') === false) {
            throw new RuntimeException('Missing language constraint');
        }
        $id = (int)substr($sql, -1);
        return (object)['EOF' => $id === 1, 'fields' => ['products_name' => [1=>null, 2=>'Dos', 3=>' ', 4=>'Cuatro'][$id]]];
    }
};
foreach (array_slice($argv, 1) as $file) {
    $src = file_get_contents($file);
    $start = strpos($src, 'foreach ($listing_results as $item) {');
    $end = strpos($src, "\n            }\n        }\n        break;", $start);
    if ($start === false || $end === false) {
        throw new RuntimeException('Product listing loop missing');
    }
    $listing_results = [['products_id'=>1, 'products_name'=>null], ['products_id'=>2], ['products_id'=>3], ['products_id'=>4, 'products_name'=>'Cuatro']];
    $listing_schema = [];
    $list_pos = 1;
    $image_default_facebook = '';
    eval(substr($src, $start, $end - $start) . "\n}");
    if ($listing_schema !== [[1, 'Dos'], [2, 'Cuatro']]) {
        throw new RuntimeException('Unexpected translated items in ' . $file);
    }
}
