<?php
$token = "ISI_DENGAN_ACCESS_TOKEN_KAMU";

$query = "chicken"; 
$url = "https://platform.fatsecret.com/rest/food/autocomplete/v2?search_expression=" . urlencode($query);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    "Authorization: Bearer $token"
));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
echo "<pre>";
print_r($data);
echo "</pre>";
?>
