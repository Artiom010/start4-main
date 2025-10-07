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

<form class="myEdit" action="" method="post" enctype="multipart/form-data">
    <?php foreach (get_languages() as $key=>$language) {?>
        <div class="mb-3 form-floating">
            <input
                    value="<?=$item['translations'][$key]['id']?>"
                    type="hidden"
                    name="trans[<?=$key?>][id]"
                    id="trans[<?=$key?>][id]"
            >
        </div>
    <?php }?>
    <div class="row">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab" aria-controls="general" aria-selected="true">
                    <?=lang('App.General')?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#seo" type="button" role="tab" aria-controls="seo" aria-selected="false">
                    <?=lang('App.Seo')?>
                </button>
            </li>
        </ul>
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
                <?php foreach (get_languages() as $key=>$language) {?>
                    <div class="mb-3 form-floating">
                        <input
                                value="<?=$item['translations'][$key]['title']?>"
                                type="text"
                                class="form-control form-control-sm"
                                name="trans[<?=$key?>][title]"
                                id="trans[<?=$key?>][title]"
                        >
                        <label for="trans[<?=$key?>][title]" class="form-label"><?=lang('App.Title')?> <?=strtoupper($key)?></label>
                    </div>
                <?php }?>
                <?php foreach (get_languages() as $key=>$language) {?>
                    <div class="mb-3">
                        <label class="form-label"><?=lang('App.Text')?> <?=strtoupper($key)?></label>
                        <div class="mb-3 editor" data-name="trans[<?=$key?>][text]">
                            <?=($item['translations'][$key]['text'])?>
                        </div>
                    </div>
                <?php }?>
                <div class="mb-3">
                    <label for="formFile" class="form-label"><?=lang('App.Image')?></label>
                    <input class="form-control" name="img" type="file" id="img">
                    <?php if($item['img']) {?>
                        <div class="mt-3 relative-item">
                            <button  data-table="<?=$table?>"
                                     data-id="<?= $item['id'] ?>"
                                     data-col="img"
                                     class="btn btn-danger btn-absolute mine_delete_col">
                                <i class="align-middle" data-feather="trash-2"></i>
                            </button>
                            <img src="<?='/uploads/<?=$table?>/'.$item['img']?>" class="rounded img-thumbnail">
                        </div>
                    <?php }?>
                </div>
                <div class="mb-3 form-floating">
                    <button type="submit" class="btn btn-primary"><?=lang('App.Save')?></button>
                </div>
            </div>
            <div class="tab-pane fade" id="seo" role="tabpanel" aria-labelledby="seo-tab">
                <?php foreach (get_languages() as $key=>$language) {?>
                    <div class="mb-3 form-floating">
                        <input
                                value="<?=$item['translations'][$key]['seoTitle']?>"
                                type="text"
                                class="form-control form-control-sm"
                                name="trans[<?=$key?>][seoTitle]"
                                id="trans[<?=$key?>][seoTitle]"
                        >
                        <label for="trans[seoTitle][<?=$key?>][seoTitle]" class="form-label"><?=lang('App.SeoTitle')?> <?=strtoupper($key)?></label>
                    </div>
                <?php }?>
                <?php foreach (get_languages() as $key=>$language) {?>
                    <div class="mb-3 form-floating">
                                        <textarea
                                                type="text"
                                                class="form-control form-control-sm"
                                                name="trans[<?=$key?>][seoKeywords]"
                                                id="trans[<?=$key?>][seoKeywords]"
                                        ><?=$item['translations'][$key]['seoKeywords']?></textarea>
                        <label for="trans[<?=$key?>][seoKeywords]" class="form-label"><?=lang('App.SeoKeywords')?> <?=strtoupper($key)?></label>
                    </div>
                <?php }?>
                <?php foreach (get_languages() as $key=>$language) {?>
                    <div class="mb-3 form-floating">
                                        <textarea
                                                class="form-control form-control-sm"
                                                name="trans[<?=$key?>][seoDesc]"
                                                id="trans[<?=$key?>][seoDesc]"
                                        ><?=$item['translations'][$key]['seoDesc']?></textarea>
                        <label for="trans[<?=$key?>][seoDesc]" class="form-label"><?=lang('App.SeoDesc')?> <?=strtoupper($key)?></label>
                    </div>
                <?php }?>
                <div class="mb-3 form-floating">
                    <button type="submit" class="btn btn-primary"><?=lang('App.Save')?></button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>

    const form = document.querySelector('form.myEdit');
    let editors = document.querySelectorAll('.editor');

    if (editors) {
        for (let index = 0; index < editors.length; index++) {
            let editor = editors[index];
            //let value = $(editor).data('value');
            let name = $(editor).data('name');

            const quill = new Quill(editor, {
                modules: {
                    toolbar: [
                        [{ header: [1, 2, 3] }],
                        ['bold', 'italic', 'underline', 'blockquote'],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        [{direction:'rtl'}, {align: ['', 'center', 'right', 'justify']}],
                        ['image', 'video', 'link'],
                    ],
                    clipboard: {
                        matchVisual: false // Dezactivează stilurile externe la lipire
                    }
                },
                theme: 'snow'
            });


            //quill.setContents(value);

            form.addEventListener('formdata', (event) => {
                event.formData.append(name, quill.root.innerHTML);
            });
        }
    }

</script>

<style>
    .editor {
        background: #fff;
        max-height: 180px;
        overflow: auto;
    }
</style>

<?= $this->endSection(); ?>

