<!doctype html>
<html lang="vi">

<head>
    <title>Admin</title>
    <meta name="robots" content="noindex, nofollow">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <?= csrf_meta() ?>
    <script>
        let baseUrl = "<?= base_url() ?>";
        let admin_path = "/admin"
    </script>
    <link href="<?= mix('/css/admin.css'); ?>" rel="stylesheet">
    <link href='/static/boxicons/css/boxicons.min.css' rel='stylesheet'>
    <script src="/static/jquery-3.5.1.min.js"></script>
    <script src="<?= mix('/js/admin.js') ?>"></script>
    <script>
        if (window.axios) {
            window.axios.defaults.headers.common['X-CSRF-TOKEN'] = '<?= csrf_hash() ?>';
            window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
        }

        window.destroyItem = function(event, ctr) {
            if (event && event.preventDefault) event.preventDefault();
            var $el = ctr ? ($(ctr).closest('a').length ? $(ctr).closest('a') : $(ctr)) : $(event ? (event.currentTarget || event.target) : this).closest('a');
            var href = $el.attr('href');
            if (!href) return;

            var performDelete = function() {
                var headers = {
                    'X-CSRF-TOKEN': '<?= csrf_hash() ?>',
                    'X-Requested-With': 'XMLHttpRequest'
                };
                var done = function(response) {
                    var id = (response.data && response.data.id) || href.split('/').pop();
                    $("#item-" + id).slideUp(500, function() { $(this).remove(); });
                    showSuccess();
                };
                var failed = function(error) {
                    var message = error.response && error.response.data && error.response.data.message;
                    if (message) {
                        CustomAlert({ title: "Thông báo", body: message, danger: true });
                    } else {
                        showError();
                    }
                };

                axios.delete(href, { headers: headers }).then(done).catch(function(error) {
                    // Một số hosting chặn phương thức DELETE: gửi lại bằng POST
                    var status = error.response ? error.response.status : 0;
                    if ([403, 405, 501].indexOf(status) === -1) return failed(error);
                    axios.post(href, new URLSearchParams({
                        _method: 'DELETE',
                        '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                    }), { headers: headers }).then(done).catch(failed);
                });
            };

            var conf = {
                title: "Thông báo",
                body: "Xóa mục này?",
                btn_yes: "Xóa",
                btn_no: "Hủy"
            };

            if (typeof CustomConfirm === 'function') {
                CustomConfirm(conf, function(confirmed) {
                    if (confirmed) {
                        performDelete();
                    }
                });
            } else if (confirm("Bạn có chắc chắn muốn xóa mục này không?")) {
                performDelete();
            }
        };

        $(document).on('click', '.destroy-item-resource', function(event) {
            event.preventDefault();
            destroyItem(event, this);
        });

        // Mở / đóng menu trái
        $(document).on('click', '.toogle-menu-main', function(event) {
            event.preventDefault();
            $('body').toggleClass(window.innerWidth < 768 ? 'sidebar-open' : 'sidebar-collapse');
        });
    </script>
    <script type="text/javascript" src="/static/tinymce/tinymce.min.js"></script>
</head>

<body class="layout-fixed">
    <div class="wrapper">
        <?= $this->include('layouts/admin/header') ?>
        <?= $this->include('layouts/admin/left') ?>

        <div class="content-wrapper">
            <div class="main-container">
                <div class="w-full">
                    <div class="middle-container w-full p-4">
                        <?= $this->renderSection('content') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>