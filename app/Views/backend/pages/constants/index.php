<?= $this->extend('backend/layouts/main'); ?>
<?= $this->section('content'); ?>

<h1 class="h3 mb-3"><strong><?=$title?></strong></h1>

<form action="" method="post" class="accordion" id="accordionExample">
    <?php foreach ($objects as $item){?>
        <div class="accordion-item">
            <h2 class="accordion-header" id="heading<?=$item['id']?>">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?=$item['id']?>" aria-expanded="true" aria-controls="collapse<?=$item['id']?>">
                    <?=$item['name']?>
                </button>
            </h2>
            <div id="collapse<?=$item['id']?>" class="accordion-collapse collapse show" aria-labelledby="heading<?=$item['id']?>" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    <div class="row">
                        <?php foreach (get_languages() as $key=>$language) {?>
                                <div class="col">
                                    <div class="form-floating">
                                        <?php if($item['type'] == 1){?>
                                        <input
                                                value="<?=$item[$key]?>"
                                                type="text"
                                                class="form-control form-control-sm"
                                                name="<?=$key?>[<?=$item['id']?>]"
                                                id="<?=$key?>"
                                        >
                                        <?php } else {?>
                                            <textarea class="form-control" name="<?=$key?>[<?=$item['id']?>]"><?=$item[$key]?></textarea>
                                        <?php }?>
                                        <label for="<?=$key?>[<?=$item['id']?>]" class="form-label"><?=strtoupper($key)?></label>
                                    </div>
                                </div>
                        <?php }?>
                    </div>
                </div>
            </div>
        </div>
    <?php }?>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary"><?=lang('App.Save')?></button>
    </div>
</form>

<?= $this->endSection(); ?>
