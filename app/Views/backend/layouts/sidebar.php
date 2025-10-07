<nav id="sidebar" class="sidebar js-sidebar">
    <div class="sidebar-content js-simplebar">
        <a class="sidebar-brand" href="<?=DEVELOPER_SITE?>" target="_blank">
            <img style="max-width: 100px;" class="align-middle" src="<?=base_url('backend/assets/img/icons/ilab.png')?>" alt="">
        </a>
        <ul class="sidebar-nav">
            <?php
            $sidebar_menu = array(
                'menu' => array('name' => lang("App.Menu"), 'ico' => 'menu'),
                'constants' => array('name' => lang("App.Constants"), 'ico' => 'file-text'),
                

                // 'all_for_products' => array('name' => 'Products', 'ico' => 'box',
                //     'childs' => array(
                //         'constants' => array('name' => lang("App.Constants"), 'ico' => 'file-text'),
                //         'categories' => array('name' => 'Categories'),
                //         'products' => array('name' => 'Products')
                //     )),

            );
            ?>
            <?php foreach ($sidebar_menu as $key=>$sidebar_item) {
                if (!isset($sidebar_item['childs'])) { ?>
                    <li class="sidebar-item <?= (uri(2) == $key) ? 'active' : ''; ?>">
                        <a class="sidebar-link" href="<?= base_url(ADM_CONTROLLER."/".$key); ?>">
                            <i class="align-middle" data-feather="<?= $sidebar_item['ico']; ?>"></i>
                            <span class="align-middle"><?= $sidebar_item['name']; ?></span>
                        </a>
                    </li>
                <?php } else { ?>
                    <li class="sidebar-item <?= (in_array(uri(2), array_keys($sidebar_item['childs']))) ? 'active' : ''; ?>">
                        <a data-bs-target="#<?= $key ?>" data-bs-toggle="collapse" class="sidebar-link collapsed" aria-expanded="<?= (in_array(uri(2), array_keys($sidebar_item['childs']))) ? 'true' : 'false'; ?>">
                            <i class="align-middle" data-feather="<?= $sidebar_item['ico']; ?>"></i> <span class="align-middle"><?= $sidebar_item['name']; ?></span>
                        </a>
                        <ul id="<?= $key ?>" class="sidebar-dropdown list-unstyled collapse <?= (in_array(uri(2), array_keys($sidebar_item['childs']))) ? ' show' : ''; ?> " data-bs-parent="#sidebar">
                            <?php foreach ($sidebar_item['childs'] as $secondKey=>$child) : ?>
                                <li class="sidebar-item <?= (uri(2) == $secondKey) ? 'active' : ''; ?>">
                                    <a class="sidebar-link" href="<?= base_url(ADM_CONTROLLER . '/' . $secondKey); ?>">
                                        <?= $child['name']; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                <?php
                }
            } ?>
        </ul>
    </div>
</nav>
