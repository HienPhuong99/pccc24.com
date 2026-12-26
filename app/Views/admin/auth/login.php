<!doctype html>
<html lang="vi">

<head>
    <title>Admin Login</title>
    <meta name="robots" content="noindex, nofollow">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <link href="<?= mix('/css/admin.css'); ?>" rel="stylesheet">
    <script src="/static/jquery-3.5.1.min.js"></script>
    <script src="<?= mix('/js/admin.js') ?>"></script>
    <script type="text/javascript" src="/static/tinymce/tinymce.min.js"></script>
    <link href='/static/boxicons/css/boxicons.min.css' rel='stylesheet'>
</head>

<body>
    <main>
        <div class="container">
            <div class="w-full gap-4">
                <div class="middle-container w-full">
                    <div class="login-panel mt-5">
                        <h1 class="m-0 mb-3">
                            <i class="fa fa-user"></i>
                            Đăng nhập
                        </h1>
                        <form action="<?= route_to('admin/login') ?>" method="POST" class="formAjax">
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="text" name="email" id="email" class="form-control required">
                            </div>
                            <div class="form-group">
                                <label for="password">Mật khẩu</label>
                                <input type="password" name="password" id="password" class="form-control required">
                            </div>
                            <div class="form-group mt-3 mb-1">
                                <button type="submit" class="btn btn-primary">
                                    Đăng nhập
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

</body>

</html>