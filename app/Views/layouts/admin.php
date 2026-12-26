<!doctype html>
<html>

<head>
    <title>Admin</title>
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
                var csrfData = {};
                csrfData['<?= csrf_token() ?>'] = '<?= csrf_hash() ?>';
                csrfData['_method'] = 'DELETE';

                axios({
                    method: 'delete',
                    url: href,
                    data: csrfData,
                    headers: {
                        'X-CSRF-TOKEN': '<?= csrf_hash() ?>',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(function(response) {
                    var id = (response && response.data && response.data.id) ? response.data.id : null;
                    if (!id) {
                        var parts = href.split('/');
                        id = parts[parts.length - 1];
                    }
                    if (id) {
                        $("#item-" + id).slideUp(500, function() { $(this).remove(); });
                    }
                    if (typeof showSuccess === 'function') {
                        showSuccess();
                    }
                })
                .catch(function(error) {
                    // Fallback to POST with _method=DELETE if WAF / host blocks raw HTTP DELETE
                    axios.post(href, csrfData, {
                        headers: {
                            'X-CSRF-TOKEN': '<?= csrf_hash() ?>',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(function(response) {
                        var id = (response && response.data && response.data.id) ? response.data.id : null;
                        if (!id) {
                            var parts = href.split('/');
                            id = parts[parts.length - 1];
                        }
                        if (id) {
                            $("#item-" + id).slideUp(500, function() { $(this).remove(); });
                        }
                        if (typeof showSuccess === 'function') {
                            showSuccess();
                        }
                    })
                    .catch(function(err) {
                        if (typeof showError === 'function') {
                            showError();
                        } else {
                            alert("Không thể xóa được mục này");
                        }
                    });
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