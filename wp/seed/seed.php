<?php
// Zkušební data pro lokální vývoj. Na ostrém webu se nespouští.
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
function unl_seed_term($name,$slug,$parent=0){$t=get_term_by('slug',$slug,'product_cat');if($t)return $t->term_id;$r=wp_insert_term($name,'product_cat',['slug'=>$slug,'parent'=>$parent]);return $r['term_id'];}
function unl_seed_img($file,$pid){$tmp=wp_tempnam($file);copy($file,$tmp);return media_handle_sideload(['name'=>basename($file),'tmp_name'=>$tmp],$pid);}
$zn=unl_seed_term('Značky','znacky');$dm=unl_seed_term('Dámská móda','damska-moda');$pm=unl_seed_term('Pánská móda','panska-moda');
$kb=unl_seed_term('Kabelky & batohy','kabelky-a-batohy',$dm);$tb=unl_seed_term('Tašky & batohy','tasky-a-batohy',$pm);
$B=[];foreach(['Hermès'=>'hermes','Chanel'=>'chanel','Christian Dior'=>'christian-dior','Louis Vuitton'=>'louis-vuitton','Gucci'=>'gucci','Fendi'=>'fendi','Celine'=>'celine','Rolex'=>'rolex','Cartier'=>'cartier'] as $n=>$s)$B[$n]=unl_seed_term($n,$s,$zn);
$P=[['3824','Chanel','Classic Medium Double Flap Bag Caviar Leather 2016',160000,0,'d',0],['4096','Christian Dior','Lady Dior Python',95000,0,'d',0],['4484','Celine','Classic Box Lizard',57500,1,'d',0],['6767','Louis Vuitton','Pochette Voyage MM Monogram Eclipse',19000,1,'p',0],['7567','Hermès','Birkin 35 Blue Electric',329000,0,'d',0],['5330','Christian Dior','Mini Lady Dior Embroidery',85000,1,'d',0],['4172','Chanel','Chevron Quilted Flap Bag Red Leather',72000,0,'d',0],['3843','Chanel','Classic Wallet on Chain',39900,0,'d',0],['6755','Fendi','Mini Peekaboo',31500,0,'d',37000],['4031','Gucci','GG Marmont Chevron',32500,0,'d',0],['4061','Gucci','GG Marmont',28500,0,'d',0],['6490','Louis Vuitton','Alma GM Monogram Multicolore',24500,0,'d',0],['6990','Louis Vuitton','Mini Pochette',12500,0,'d',0]];
$dir=dirname(__FILE__);$t=time()-count($P)*3600;
foreach($P as $i=>$p){
  if(wc_get_product_id_by_sku('DEV-'.$p[0])){echo "skip {$p[0]}\n";continue;}
  $pr=new WC_Product_Simple();$pr->set_name(mb_strtoupper($p[1]).' '.$p[2]);$pr->set_sku('DEV-'.$p[0]);
  if($p[6]){$pr->set_regular_price($p[6]);$pr->set_sale_price($p[3]);}else $pr->set_regular_price($p[3]);
  $pr->set_manage_stock(true);$pr->set_stock_quantity(1);$pr->set_sold_individually(true);
  $pr->set_category_ids([$B[$p[1]],$p[5]==='p'?$tb:$kb,$p[5]==='p'?$pm:$dm]);
  $pr->set_short_description('Kousek v krásném stavu, prověřený v našem butiku.');
  $pr->set_date_created($t+$i*3600);
  $id=$pr->save();
  update_post_meta($id,'_unl_stav',$p[4]?'nove':'jako-nove');
  update_post_meta($id,'_unl_soucasti',$p[0]==='4096'?['dustbag','certifikat','popruh']:['dustbag']);
  $a=unl_seed_img("$dir/p-{$p[0]}.jpg",$id);if(!is_wp_error($a)){set_post_thumbnail($id,$a);update_post_meta($a,'_unl_cutout',1);}
  if($p[0]==='4096'){$g=[];foreach(['r-4098.jpg','r-4099.jpg'] as $f){$x=unl_seed_img("$dir/$f",$id);if(!is_wp_error($x))$g[]=$x;}$pr=wc_get_product($id);$pr->set_gallery_image_ids($g);$pr->save();}
  echo "ok {$p[0]} #$id\n";
}
