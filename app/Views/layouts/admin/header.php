<nav class="pl-4 main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <a class="btn btn-sm btn-outline-info toogle-menu-main mr-2" data-widget="pushmenu" href="#" role="button">
        <i class='bx bx-menu'></i>
    </a>

    <?= $this->renderSection('search') ?>
    <?= $this->renderSection('actions') ?>
</nav>