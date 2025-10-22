<?php
if (empty($pageInfo["title"])) {
 $title = "ダミー";
} else {
 $title = "ダミー｜ " . $pageInfo["title"];
}
if (empty($pageInfo["description"])) {
 $description = "ダミーダミーダミーダミーダミー";
} else {
 $description = $pageInfo["description"];
}
if (!empty($pageInfo["bodyId"])) {
 $body = 'class="page-' . $pageInfo["bodyId"] . '"';
} else {
 $body = "";
}
$documentRoot = "";
$siteRoot = $_SERVER['DOCUMENT_ROOT'] . $documentRoot;
$thisPageUrl = 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
?>

<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">

<!-- seo -->
<title><?php echo $title; ?></title>
<meta name="viewport" content="width=device-width">
<meta name="format-detection" content="telephone=no,email=no">
<meta name="description" content="<?php echo $description; ?>">

<!-- common css -->
<link rel="stylesheet" href="<?php echo $documentRoot; ?>/assets/css/common.css">

<!-- common js -->
<script src="<?php echo $documentRoot; ?>/assets/js/common.js"></script>