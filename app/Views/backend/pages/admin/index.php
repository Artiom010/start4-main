<?= $this->extend('backend/layouts/main'); ?>
<?= $this->section('content'); ?>

<h1 class="h3 mb-3"><strong><?=$title?></strong></h1>

<div class="row">
    <div class="col-12 col-lg-12 col-xxl-12 d-flex">
        <div class="card flex-fill">
            <div class="card-header">
                <h5 class="card-title mb-0"><button class="btn btn-primary btn-sm float-end btnAdd" data-bs-toggle="modal" data-bs-target="#formUserModal">
                        <i class="align-middle" data-feather="plus"></i>
                    </button></h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover my-0">
                        <thead>
                        <tr>
                            <th><?=lang('App.Login')?></th>
                            <th style="width: 115px"><?=lang('App.Action')?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($admins as $admin) : ?>
                            <tr>
                                <td><?= $admin['login']; ?></td>
                                <td>
                                    <a href="<?= base_url( $edit_path . $admin['id']); ?>" class="btn btn-info btnEdit">
                                        <i class="align-middle" data-feather="edit-2"></i>
                                    </a>

                                    <?php if ($admin['login'] != session()->get('admin_login')) : ?>
                                        <a href="<?= base_url( $delete_path . $admin['id']); ?>" class="d-inline">
                                            <button class="btn btn-danger" onclick="return confirm('<?= lang('App.Sure') ?> ?')">
                                                <i class="align-middle" data-feather="trash-2"></i>
                                            </button>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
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

            <form action="<?= base_url($add_path); ?>" method="post">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 col-sm-6">
                            <div class="form-floating">
                                <input value="" name="login" type="text" id="login" class="form-control">
                                <label for="login"><?=lang('App.Login')?></label>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="form-floating">
                                <input value="" name="password" type="password" id="password" class="form-control">
                                <label for="password"><?=lang('App.Password')?></label>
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

<?= $this->endSection(); ?>
