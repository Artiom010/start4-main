<?= $this->extend('backend/layouts/main'); ?>
<?= $this->section('content'); ?>

    <nav aria-label="breadcrumb" class="mb-2">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?=$path?>"><?=$parent?></a>
            </li>
            <li class="breadcrumb-item active" aria-current="page"><?=$title?></li>
        </ol>
    </nav>

    <h1 class="h3 mb-3"><strong><?=$title?></strong></h1>

    <form action="" method="post" autocomplete="off">
        <div class="row">
            <div class="col-md-6 col-sm-6">
                <div class="form-floating">
                    <input readonly value="<?=$item->login?>" name="login" type="text" id="login" class="form-control">
                    <label for="login"><?=lang('App.Login')?></label>
                </div>
            </div>
            <div class="col-md-6 col-sm-6">
                <div class="form-floating">
                    <input value="" name="password" type="password" id="password" class="form-control" autocomplete="off">
                    <label for="password"><?=lang('App.Password')?></label>
                </div>
            </div>
            <div class="col-xl-4 col-sm-auto col-12">
                <div class="d-flex">
                    <button type="submit" class="btn btn-primary"><?=lang('App.Save')?></button>
                </div>
            </div>
        </div>
    </form>

<?= $this->endSection(); ?>
