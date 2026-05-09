<!doctype html>
<html lang="tr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Trendyol Stok Sorgulama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<style>
thead th {
  position: sticky;
  top: 0;
  background: #fff;
  z-index: 10;
}

.table-container {
  max-height: 600px;
  overflow-y: auto;
}

table { border-collapse: collapse; }


</style>

 

 </head>
  <body>
<h1>TRENDYOL</h1>
<?PHP


function geturl($u,$id)
{
	$parsed = parse_url($u);

$cleanUrl =
    $parsed['scheme'] . '://' .
    $parsed['host'] .
    ($parsed['path'] ?? '');

return $cleanUrl ."?boutiqueId=61&merchantId=$id&sav=true";
}

$url = "https://www.trendyol.com/ocean/extramag-uclu-kombinasyon-magnezyum-200-mg-takviye-edici-gida-60-tablet-p-272994269";

//$url = "https://www.trendyol.com/kiperin/5x-coklu-magnezyum-taurat-bisglisinat-malat-sitrat-l-treonat-60-kapsul-akilli-gida-takviyesi-p-888377277";
?>
<form class="row g-3" action='ty.php' method="post">
  <div class="col-12">
    <label for="staticEmail2" class="visually-hidden">Email</label>
    <input type="text" name="url"  class="form-control" id="staticEmail2" value="<?=isset($_POST['url']) ? $_POST['url'] : $url?>">
  </div>
 <br>
  <div class="col-auto">
    <button type="submit" class="btn btn-primary mb-3">Gönder</button>
  </div>
</form>




<?php


if (isset($_POST['url']))
{
$url = $_POST['url']	;

// 1. Sayfayı çek
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_USERAGENT => "Mozilla/5.0 (Windows NT 10.0; Win64; x64)"
]);

$html = curl_exec($ch);
curl_close($ch);

// 2. JS değişkenini yakala
//preg_match('/window\["__envoy_product-detail__PROPS"\]\s*=\s*(\{.*?\});<\/script>/s', $html, $matches);



preg_match(
    '/__envoy_product-detail__PROPS"\]\s*=\s*(.*?)<\/script>/s',
    $html,
    $matches
);



if (!isset($matches[1])) {
    die("Veri bulunamadı");
}

$json = $matches[1];

// 3. JSON düzelt (gerekirse)
$json = trim($json);


// 4. PHP array'e çevir
$data = json_decode($json, true);

// 5. Kontrol
if (json_last_error() !== JSON_ERROR_NONE) {
    die("JSON parse hatası: " . json_last_error_msg());
}

// 6. Örnek kullanım
//echo "<pre>";
//print_r($data);
//echo "</pre>";

$product = $data["product"];


// Örnek: ürün adı
//echo $data["product"]["name"] ?? "Ürün adı yok";

// Örnek: fiyat
//echo $data["product"]["price"]["sellingPrice"] ?? "Fiyat yok";

?>

<img src="<?=$product["images"][0] ?? "https://upload.wikimedia.org/wikipedia/commons/1/14/No_Image_Available.jpg";?>" height="250px">
<H2><?=$product["name"] ?? "Ürün adı yok";?></H2>
<H5>Marka: <?=$product["brand"]['name'];?></H2>
<h5><?=$product["category"]['hierarchy']?></h5>

<div class="table-container">
<table class="table">
<thead>
	<tr>
		<th>No:</th>
		<th>Satıcı Id:</th>
		<th>Satıcı Adı:</th>
		<th>Puan:</th>
		<th>Barkod:</th>
		<th>Satış Fiyatı:</th>
		
		<th>Stok:</th>
	</tr>
	</thead>
<?php

$mb = $product['merchantListing'];

?>
<tr class="table-warning">
<td>1</td>
	<td><a href="<?=geturl($url,$mb['merchant']['id'])?>" target="_blank"><?=$mb['merchant']['id']?></a></td>
	<td><img src="<?=$mb['merchant']['logoUrl']?>" height="25px" /><?=$mb['merchant']['name']?></td>
	<td style="background-color:<?=$mb['merchant']['sellerScore']['color']?>"><?=$mb['merchant']['sellerScore']['value']?></td>
	<td><?=$mb['winnerVariant']['barcode']?></td>
	<td>
	<?php
	if($mb['winnerVariant']['price']['sellingPrice']['text'] != $mb['winnerVariant']['price']['discountedPrice']['text'])
	{ ?>
	
	<del><?=$mb['winnerVariant']['price']['sellingPrice']['text']?></del> /<?php } ?> <?=$mb['winnerVariant']['price']['discountedPrice']['text']?></td>



<td><?=$mb['winnerVariant']['quantity']?> Adet</td>

</tr>	




<?php
if(isset($product['merchantListing']['otherMerchants'])) {
	$i=2;
foreach($product['merchantListing']['otherMerchants'] as $m)
{
?>
	
	
	<tr <?= $m['id']=='1147653' ? 'class="table-success"': null ?>>
	<td><?=$i++?></td>
	<td><a href="<?=geturl($url,$m['id'])?>" target="_blank"><?=$m['id']?></a></td>
	<td><?=$m['name']?></td>
	<td style="background-color:<?=$m['sellerScore']['color']?>"><?=$m['sellerScore']['value']?></td>
		<td><?=$m['variants'][0]['barcode']?></td>
	<td><?=$m['variants'][0]['price']['originalPrice']['text']?></td>

	<td><?=$m['variants'][0]['quantity']?> Adet</td>




</tr>	
	

<?php } } ?>

	</table>
</div>


<?php } else { ?>
<code>URL Bulunamadı...</code>

<?php } ?>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<h2>AHmet Ünal </h2> 

 </body>
</html>