<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="keywords" content="">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <title><?=BODY_TITLE?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
    <link href="<?= base_url('backend/assets/css/app.css') ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="<?= base_url('backend/assets/js/app.js') ?>"></script>
</head>

<body>
<main class="d-flex w-100">
    <div class="container d-flex flex-column">
        <div class="row vh-100">
            <div class="col-sm-10 col-md-8 col-lg-6 mx-auto d-table h-100">
                <div class="d-table-cell align-middle">
                    <?= $this->include('backend/layouts/alerts'); ?>
                    <div class="card">
                        <div class="card-body">
                            <div class="text-center mt-4">
                                <img style="max-width: 150px;" src="/backend/assets/img/icons/ilab-colored.png" alt="">
                            </div>
                            <div class="m-sm-4">
                                <form action="<?= $path ?>" method="POST">
                                    <div class="mb-3">
                                        <label class="form-label"><?=lang('App.Login')?></label>
                                        <input class="form-control form-control-lg" type="text" name="login" placeholder="<?=lang('App.Login')?>" />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label"><?=lang('App.Password')?></label>
                                        <input class="form-control form-control-lg" type="password" name="password" placeholder="<?=lang('App.Password')?>" />
                                    </div>
                                    <div class="text-center mt-3">
                                        <button type="submit" class="btn btn-lg btn-primary"><?=lang('App.Login')?></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</main>
</body>

</html>
