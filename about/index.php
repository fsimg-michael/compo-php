<?php
$pageTitle = "";
$pageInfo = array(
 "title" => $pageTitle,
 "description" => "",
 "bodyId" => "about",
);
?>
<!DOCTYPE html>
<html lang="ja" prefix="og: http://ogp.me/ns#">

<head>
 <?php include(dirname(__FILE__) . '/../parts/head.php'); ?>
 <link rel="stylesheet" href="/assets/css/about.css">
</head>

<body <?php echo $body; ?>>

 <?php include($siteRoot . '/parts/header.php'); ?>

 <main class="main">
  <h1>About</h1>
  <!-- コンテンツ -->
 </main>

 <?php include($siteRoot . '/parts/footer.php'); ?>

</body>

</html>