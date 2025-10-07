<!DOCTYPE html>
<html lang="en">
<head>
    <title><?=$seo_title?></title>
    <meta content="<?= $seo_desc ?>" name="description">
    <meta content="<?= $seo_keywords ?>" name="keywords">
    <meta property="og:type" content="website"/>
    <meta property="og:title" content="<?= $seo_title ?>"/>
    <meta property="og:description" content="<?= $seo_desc ?>"/>
    <meta property="og:image:type" content="image/jpeg"/>
    <meta property="og:image:width" content="200"/>
    <meta property="og:image:height" content="200"/>
    <meta charset="UTF-8">
    <meta name="format-detection" content="telephone=no">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('/frontend/css/style.css') ?>">

</head>
<body>
    <div class="wraper">
        <?= $this->include('frontend/layouts/header'); ?>

        <?= $this->renderSection('content'); ?>



        <?= $this->include('frontend/layouts/footer'); ?>
    </div>

    		<!-- <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
<script src="/frontend/js/vendors.min.js"></script>
<script src="/frontend/js/app.min.js"></script>
</body>
</html>

