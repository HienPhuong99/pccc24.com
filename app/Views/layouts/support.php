<div class="main-widget">
    <div class="def-content element unsee">
        <div class="def-header">
            Liên hệ với chúng tôi
            <button type="button" class="close-icon" title="Đóng" aria-label="Đóng">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-x"
                    viewBox="0 0 16 16">
                    <path
                        d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z">
                    </path>
                </svg>
            </button>
        </div>

        <div class="py-2" id="SupportApp"></div>

    </div>
    <div class="out-circle">
        <div class="main-icon">
            <svg width="20" height="20" viewBox="0 0 20 20" version="1.1" xmlns="http://www.w3.org/2000/svg"
                xmlns:xlink="http://www.w3.org/1999/xlink">
                <g transform="translate(-825 -308)">
                    <g>
                        <path transform="translate(825 308)" fill="#FFFFFF"
                            d="M 19 4L 17 4L 17 13L 4 13L 4 15C 4 15.55 4.45 16 5 16L 16 16L 20 20L 20 5C 20 4.45 19.55 4 19 4ZM 15 10L 15 1C 15 0.45 14.55 0 14 0L 1 0C 0.45 0 0 0.45 0 1L 0 15L 4 11L 14 11C 14.55 11 15 10.55 15 10Z">
                        </path>
                    </g>
                </g>
            </svg>
            <p>
                Hỗ trợ
            </p>
        </div>
        <button type="button" class="close-icon element unsee" aria-label="Mở hoặc đóng hộp hỗ trợ" aria-expanded="false">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-x"
                viewBox="0 0 16 16">
                <path
                    d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z">
                </path>
            </svg>
        </button>
    </div>
</div>


<div class="zalo-live-fixed ">
    <div class="gap-2 grid">
        <?php foreach (getZaloSupports() as $index => $support): ?>
            <a href="https://zalo.me/<?= str_replace(' ', '', $support->content) ?>" title="Zalo" target="_blank" rel="noopener">
                <img src="/images/zalonew_<?= $index % 2 + 1 ?>.png" alt="Chat Zalo <?= esc($support->content) ?>" width="50" height="50">
            </a>
        <?php endforeach; ?>
    </div>
</div>


<button type="button" aria-label="Lên đầu trang" class="scroll-top scroll-to-target" data-target="html">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
        class="w-6 h-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5"></path>
    </svg>

</button>