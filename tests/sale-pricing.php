<?php
declare(strict_types=1);
define('IS_ADMIN_FLAG', false);
$legacy = ($argv[1] ?? '') === 'legacy';
require dirname(__DIR__) . ($legacy
    ? '/files/legacy/includes/templates/YOUR_TEMPLATE/jscript/SuperDataSale.php'
    : '/files/zc_plugins/SuperData/v3.0.20/catalog/includes/classes/SuperDataSale.php');
function checkSale($test, $reason) {
    if (!$test) { throw new RuntimeException($reason); }
}
$now = new DateTimeImmutable('2026-12-20 11:00:00', new DateTimeZone('America/New_York'));
$special = ['specials_new_products_price'=>'80.0000','specials_date_available'=>'2026-12-01','expires_date'=>'2026-12-26'];
$rule = ['sale_date_start'=>'2026-12-15','sale_date_end'=>'2027-01-05','sale_specials_condition'=>2,'sale_deduction_type'=>1,'sale_deduction_value'=>10];
$offer = ['price'=>'77.76','priceCurrency'=>'USD','validFrom'=>'2000-01-01'];
$sale = SuperDataSale::resolve(100,72,$special,[$rule],$now);
$a = SuperDataSale::apply($offer,$sale,1.08,2,true);
checkSale($a['price']==='77.76' && $a['priceSpecification']['price']==='108.00' && $a['priceSpecification']['priceCurrency']==='USD','Tax');
checkSale($a['priceSpecification']['priceType']==='https://schema.org/StrikethroughPrice','Original price');
checkSale($a['validFrom']==='2026-12-15T00:00:00-05:00' && $a['validThrough']==='2026-12-25T23:59:59-05:00','Overlap');
checkSale(!isset(SuperDataSale::apply($offer,$sale,1.08,2,false)['validFrom']),'Start disabled');
checkSale(SuperDataSale::resolve(100,100,[],[],$now)===[],'Regular');
checkSale(SuperDataSale::resolve(100,0,$special,[],$now)===[],'Free');
checkSale(SuperDataSale::resolve(100,79,$special,[],$now)===[],'Unexpected price');
checkSale(SuperDataSale::resolve(100,80,$special,[],$now)['dates']['validFrom']==='2026-12-01T00:00:00-05:00','Special');
checkSale(SuperDataSale::resolve(100,80,$special,[],$now->modify('+6 days'))===[],'Expired');
checkSale(SuperDataSale::resolve(100,80,$special,[],$now->modify('-1 month'))===[],'Future');
$rule['sale_specials_condition']=0;
checkSale(SuperDataSale::resolve(100,90,$special,[$rule],$now)['dates']['validThrough']==='2027-01-04T23:59:59-05:00','Override');
$rule['sale_specials_condition']=1;
checkSale(SuperDataSale::resolve(100,80,$special,[$rule],$now)['dates']['validFrom']==='2026-12-01T00:00:00-05:00','Ignore sale');
$rule['sale_deduction_type']=0;
checkSale(SuperDataSale::resolve(100,90,[],[$rule],$now)['regular']===100.0,'Amount');
$rule['sale_deduction_type']=2;
checkSale(SuperDataSale::resolve(100,10,[],[$rule],$now)['regular']===100.0,'Fixed');
$other=$rule;
$other['sale_date_end']='2027-01-06';
checkSale(SuperDataSale::resolve(100,10,[],[$rule,$other],$now)['dates']===[],'Ambiguous dates');
$special['expires_date']='0001-01-01';
$special['specials_date_available']='0000-00-00';
checkSale(SuperDataSale::resolve(100,80,$special,[],$now)['dates']===[],'Open dates');
define('TABLE_SPECIALS','specials');
define('TABLE_SALEMAKER_SALES','sales');
define('TABLE_PRODUCTS', 'products');
if (!$legacy) {
    function zen_get_product_details($id) {return (object)['fields'=>['products_model'=>'ABC','master_categories_id'=>3]];}
}
$db=new class {
    public function Execute($sql,$limit=0) {
        if (strpos($sql,'FROM products')!==false) {return (object)['EOF'=>false,'fields'=>['products_model'=>'ABC','master_categories_id'=>3]];}
        if (strpos($sql,'FROM specials')!==false) {return (object)['EOF'=>true];}
        return [['sale_date_start'=>'0001-01-01','sale_date_end'=>'0001-01-01','sale_specials_condition'=>0,'sale_deduction_type'=>1,'sale_deduction_value'=>25]];
    }
};
checkSale(SuperDataSale::lookup($db,1,100,75)['regular']===100.0,'Lookup');
echo "Promotion checks passed\n";
