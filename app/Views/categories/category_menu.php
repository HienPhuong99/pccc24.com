<div class="border rounded bg-white">
    <ul class="dropdown-menu">
        <?php foreach (getInitCategory() as $ct_root) : ?>
        <li class="dropdown-submenu nav-item-lv2">
            <a class="af1" href="<?= url_to('categories.show',  $ct_root->slug) ?>">
                <span><?= $ct_root->name ?></span>
                <?php if (count($ct_root->childrens) > 0) : ?>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <?php endif ?>
            </a>
            <?php if (count($ct_root->childrens) > 0) : ?>
            <ul class="dropdown-menu w-64 bg-white shadow rounded border-2 border-red-500">
                <?php foreach ($ct_root->childrens as $ct_child) : ?>
                <li>
                    <a class="af2" href="<?= url_to('categories.show',  $ct_child->slug) ?>">
                        <?= $ct_child->name ?>
                    </a>
                </li>
                <?php endforeach ?>
            </ul>
            <?php endif ?>
        </li>
        <?php endforeach ?>
    </ul>
</div>