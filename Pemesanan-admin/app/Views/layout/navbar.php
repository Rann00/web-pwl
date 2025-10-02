<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('/order/form') ?>">
        <img src="<?= base_url('./public/bootstrap/dashboard/logo.jpeg') ?>" alt="Logo">
        HOME Admin
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/order/form') ?>">Menu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/carts') ?>">Pesanan Cust</a>
                </li>
                <li class="nav-item">
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/orders-laporan') ?>">Laporan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('contact') ?>">About us</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
