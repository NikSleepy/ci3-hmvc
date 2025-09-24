<div style="display: flex; flex-direction: column; width: 100%; height: 100vh; padding: 10px; background-color: #1B3C53;">
    <ul class="nav nav-pills flex-column mb-auto">
        <div class="mb-3" style="text-align: start; margin-left: 10px;">
            <strong>MENU</strong>
        </div>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url(); ?>">Dasboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('/barang') ?>">Barang</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">Pesanan</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">Setting</a>
        </li>
    </ul>
</div>

<script>
    $(document).ready(function() {
        let currentUrl = window.location.pathname; // ambil path url sekarang

        $(".nav-item .nav-link").each(function() {
            let linkUrl = $(this).attr("href");

            // kalau sama dengan url sekarang, tambahkan class active
            if (currentUrl === linkUrl) {
                $(this).addClass("active");
            }
        });
    });
</script>