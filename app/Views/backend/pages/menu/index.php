<?= $this->extend('backend/layouts/main'); ?>
<?= $this->section('content'); ?>

<h1 class="h3 mb-3"><strong><?=$title?></strong></h1>

<div class="row">
    <div class="col-12 col-lg-12 col-xxl-12 d-flex">
        <div class="card flex-fill">
            <div class="card-header">
                <h5 class="card-title mb-0"><button class="btn btn-primary  float-end btnAdd" data-bs-toggle="modal" data-bs-target="#formUserModal">
                        <i class="align-middle" data-feather="plus"></i>
                    </button></h5>
            </div>
            <div class="card-body">
                <form action="<?= base_url($order_path); ?>" method="post">
                    <div class="table-responsive">
                        <table class="table tree table-hover my-0">
                            <thead>
                            <tr>
                                <th style="width: 100px"><?=lang('App.Order')?></th>
                                <th><?=lang('App.Title')?></th>
                                <th style="width: 50px"><?=lang('App.Visible')?></th>
                                <th style="width: 115px"><?=lang('App.Action')?></th>
                            </tr>
                            </thead>
                            <tbody>
                            <!--                        --><?php //= backend_categories_tree($objects, $edit_path, $delete_path) ?>
                            <?php foreach ($objects as $item) { ?>
                                <tr>
                                    <td>
                                        <input type="text" onkeyup="this.value=this.value.replace(/[^\d]/,'')" min="1"
                                               class="form-control text-center order" value="<?= $item['order'] ?>"
                                               name="so[<?= $item['id'] ?>]">
                                    </td>
                                    <td><?= $item['title']; ?></td>
                                    <td>
                                        <div class="form-check">
                                            <label>
                                                <input
                                                        data-id="<?=$item['id']?>" data-col="isShown" data-table="<?=$table?>"
                                                    <?=(!empty($item['isShown'])) ? 'checked' : ''?>
                                                        class="form-check-input mine_change_check"
                                                        type="checkbox"
                                                >
                                            </label>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="<?= base_url( $edit_path . $item['id']); ?>" class="btn btn-info ">
                                            <i class="align-middle" data-feather="edit-2"></i>
                                        </a>

                                        <?php if(isset($item['system']) and !$item['system']) {?>
                                            <a onclick="return confirm('<?= lang('App.Sure') ?>')"
                                               href="<?= base_url( $delete_path . $item['id']); ?>"
                                               class="btn btn-danger ">
                                                <i class="align-middle" data-feather="trash-2"></i>
                                            </a>
                                        <?php }?>
                                    </td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary"><?=lang('App.Refresh Order')?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="formUserModal" tabindex="-1" aria-labelledby="formUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="formUserModalLabel"><?=lang('App.Add')?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form class="myAdd" action="<?= base_url($add_path); ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body">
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
                                        <label for="trans[<?=$key?>][text]" class="form-label"><?=lang('App.Text')?> <?=strtoupper($key)?></label>
                                        <div class="mb-3 editor" data-value='' data-name="trans[<?=$key?>][text]"></div>
                                    </div>
                                <?php }?>
                            </div>
                            <div class="tab-pane fade" id="seo" role="tabpanel" aria-labelledby="seo-tab">
                                <?php foreach (get_languages() as $key=>$language) {?>
                                    <div class="mb-3 form-floating">
                                        <input
                                                type="text"
                                                class="form-control form-control-sm"
                                                name="trans[<?=$key?>][SeoTitle]"
                                                id="trans[<?=$key?>][SeoTitle]"
                                        >
                                        <label for="trans[<?=$key?>][SeoTitle]" class="form-label"><?=lang('App.SeoTitle')?> <?=strtoupper($key)?></label>
                                    </div>
                                <?php }?>
                                <?php foreach (get_languages() as $key=>$language) {?>
                                    <div class="mb-3 form-floating">
                                        <textarea
                                                type="text"
                                                class="form-control form-control-sm"
                                                name="trans[<?=$key?>][SeoKeywords]"
                                                id="trans[<?=$key?>][SeoKeywords]"
                                        ></textarea>
                                        <label for="trans[<?=$key?>][SeoKeywords]" class="form-label"><?=lang('App.SeoKeywords')?> <?=strtoupper($key)?></label>
                                    </div>
                                <?php }?>
                                <?php foreach (get_languages() as $key=>$language) {?>
                                    <div class="mb-3 form-floating">
                                        <textarea
                                                class="form-control form-control-sm"
                                                name="trans[<?=$key?>][seoDesc]"
                                                id="trans[<?=$key?>][seoDesc]"
                                        ></textarea>
                                        <label for="trans[<?=$key?>][seoDesc]" class="form-label"><?=lang('App.SeoDesc')?> <?=strtoupper($key)?></label>
                                    </div>
                                <?php }?>
                                <div class="mb-3">
                                    <label for="formFile" class="form-label"><?=lang('App.Image')?></label>
                                    <input class="form-control" name="img" type="file" id="img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary"><?=lang('App.Save')?></button>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal"><?=lang('App.Close')?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>

    const form = document.querySelector('form.myAdd');
    let editors = document.querySelectorAll('.editor');

    if (editors) {
        for (let index = 0; index < editors.length; index++) {
            let editor = editors[index];
            let name = $(editor).data('name');

            let quill = new Quill(editor, {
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

            form.addEventListener('formdata', (event) => {
                event.formData.append(name, quill.root.innerHTML);
            });
        }
    }

</script>

<script src="<?=base_url('/backend/assets/plugins/treeGrid/js/jquery.treegrid.js')?>"></script>
<script src="<?=base_url('/backend/assets/plugins/treeGrid/js/jquery.treegrid.bootstrap3.js')?>"></script>
<link href="<?=base_url('/backend/assets/plugins/treeGrid/css/jquery.treegrid.css')?>" rel="stylesheet" type="text/css"/>
<script type="text/javascript">
    $(document).ready(function () {
        $('.tree').treegrid({
            initialState: 'collapsed',
            treeColumn: 0,
        });
    });
</script>

<?= $this->endSection(); ?>
