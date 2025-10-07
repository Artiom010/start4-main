<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="keywords" content="">

    <title><?=BODY_TITLE?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="<?= base_url('backend/assets/css/app.css') ?>" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />


    <script src="<?= base_url('backend/assets/js/app.js') ?>"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="<?= base_url('backend/assets/js/personal.js') ?>"></script>
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

</head>

<body>
<div class="wrapper">
    <?= $this->include('backend/layouts/sidebar'); ?>
    <div class="main">
        <!-- HEADER: MENU + HEROE SECTION -->
        <?= $this->include('backend/layouts/header'); ?>
        <!-- CONTENT -->
        <main class="content">
            <div class="container-fluid p-0">
                <?= $this->include('backend/layouts/alerts'); ?>
                <?= $this->renderSection('content'); ?>
            </div>
        </main>
        <!-- FOOTER: DEBUG INFO + COPYRIGHTS -->
        <?= $this->include('backend/layouts/footer'); ?>
    </div>
    <script>
        window.translations = {
            ADM_CONTROLLER: '<?=ADM_CONTROLLER?>',
        };
    </script>
</div>
</body>

</html>
