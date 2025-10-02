<?= $this->extend('layout/base.php') ?>
<?= $this->section('content') ?>
<h4 class="text-center">Form Pemesanan untuk Meja <?= $meja_id ?>, Nama: <?= $nama ?></h4>
<div class="mt-4 text-center">
    <a href="<?= base_url('/order/showCart/' . $meja_id . '/' . $customer_id) ?>" class="btn btn-secondary">
        <i class="fas fa-shopping-cart"></i> Cart
    </a>
    <a href="<?= base_url('/order') ?>" class="btn btn-danger">
        <i class="fas fa-sign-out-alt"></i> Log Out
    </a>
</div>
<div class="container mt-4">
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <div class="col">
            <div class="card card-custom h-100">
                <img src="<?= base_url('./public/bootstrap/dashboard/bakso_mercon.jpeg') ?>" class="card-img-top" alt="Bakso Mercon">
                <div class="card-body">
                    <h5 class="card-title">Bakso Mercon</h5>
                    <p class="card-text">Rp 25.000</p>
                    <form action="<?= base_url('/order/addToCart') ?>" method="post">
                        <input type="hidden" name="meja_id" value="<?= $meja_id ?>">
                        <input type="hidden" name="nama" value="<?= $nama ?>">
                        <input type="hidden" name="customer_id" value="<?= $customer_id ?>">
                        <input type="hidden" name="nama_makanan" value="Bakso Mercon">
                        <input type="hidden" name="harga" value="25000">
                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Porsi</label>
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <button class="btn btn-outline-secondary btn-number" type="button" data-type="minus" data-field="jumlah_bakso_mercon">-</button>
                                </div>
                                <input type="text" name="jumlah" id="jumlah_bakso_mercon" class="form-control input-number" value="1" min="1" max="100">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary btn-number" type="button" data-type="plus" data-field="jumlah_bakso_mercon">+</button>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card card-custom h-100">
                <img src="<?= base_url('./public/bootstrap/dashboard/bakso urat.jpeg') ?>" class="card-img-top" alt="Bakso Urat">
                <div class="card-body">
                    <h5 class="card-title">Bakso Urat</h5>
                    <p class="card-text">Rp 20.000</p>
                    <form action="<?= base_url('/order/addToCart') ?>" method="post">
                        <input type="hidden" name="meja_id" value="<?= $meja_id ?>">
                        <input type="hidden" name="nama" value="<?= $nama ?>">
                        <input type="hidden" name="customer_id" value="<?= $customer_id ?>">
                        <input type="hidden" name="nama_makanan" value="Bakso Urat">
                        <input type="hidden" name="harga" value="20000">
                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Porsi</label>
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <button class="btn btn-outline-secondary btn-number" type="button" data-type="minus" data-field="jumlah_bakso_urat">-</button>
                                </div>
                                <input type="text" name="jumlah" id="jumlah_bakso_urat" class="form-control input-number" value="1" min="1" max="100">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary btn-number" type="button" data-type="plus" data-field="jumlah_bakso_urat">+</button>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card card-custom h-100">
                <img src="<?= base_url('./public/bootstrap/dashboard/mie ayam.jpeg') ?>" class="card-img-top" alt="Mie Ayam">
                <div class="card-body">
                    <h5 class="card-title">Mie Ayam</h5>
                    <p class="card-text">Rp 20.000</p>
                    <form action="<?= base_url('/order/addToCart') ?>" method="post">
                        <input type="hidden" name="meja_id" value="<?= $meja_id ?>">
                        <input type="hidden" name="nama" value="<?= $nama ?>">
                        <input type="hidden" name="customer_id" value="<?= $customer_id ?>">
                        <input type="hidden" name="nama_makanan" value="Mie Ayam">
                        <input type="hidden" name="harga" value="20000">
                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Porsi</label>
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <button class="btn btn-outline-secondary btn-number" type="button" data-type="minus" data-field="jumlah_mi_ayam">-</button>
                                </div>
                                <input type="text" name="jumlah" id="jumlah_mi_ayam" class="form-control input-number" value="1" min="1" max="100">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary btn-number" type="button" data-type="plus" data-field="jumlah_mi_ayam">+</button>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card card-custom h-100">
                <img src="<?= base_url('./public/bootstrap/dashboard/es kopi.jpeg') ?>" class="card-img-top" alt="Es Kopi">
                <div class="card-body">
                    <h5 class="card-title">Es Kopi</h5>
                    <p class="card-text">Rp 10.000</p>
                    <form action="<?= base_url('/order/addToCart') ?>" method="post">
                        <input type="hidden" name="meja_id" value="<?= $meja_id ?>">
                        <input type="hidden" name="nama" value="<?= $nama ?>">
                        <input type="hidden" name="customer_id" value="<?= $customer_id ?>">
                        <input type="hidden" name="nama_makanan" value="Es Kopi">
                        <input type="hidden" name="harga" value="10000">
                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Porsi</label>
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <button class="btn btn-outline-secondary btn-number" type="button" data-type="minus" data-field="jumlah_es_kopi">-</button>
                                </div>
                                <input type="text" name="jumlah" id="jumlah_es_kopi" class="form-control input-number" value="1" min="1" max="100">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary btn-number" type="button" data-type="plus" data-field="jumlah_es_kopi">+</button>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card card-custom h-100">
                <img src="<?= base_url('./public/bootstrap/dashboard/es lidah buaya.jpeg') ?>" class="card-img-top" alt="Es Lidah Buaya">
                <div class="card-body">
                    <h5 class="card-title">Es Lidah Buaya</h5>
                    <p class="card-text">Rp 15.000</p>
                    <form action="<?= base_url('/order/addToCart') ?>" method="post">
                        <input type="hidden" name="meja_id" value="<?= $meja_id ?>">
                        <input type="hidden" name="nama" value="<?= $nama ?>">
                        <input type="hidden" name="customer_id" value="<?= $customer_id ?>">
                        <input type="hidden" name="nama_makanan" value="Es Lidah Buaya">
                        <input type="hidden" name="harga" value="15000">
                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Porsi</label>
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <button class="btn btn-outline-secondary btn-number" type="button" data-type="minus" data-field="jumlah_es_lidah_buaya">-</button>
                                </div>
                                <input type="text" name="jumlah" id="jumlah_es_lidah_buaya" class="form-control input-number" value="1" min="1" max="100">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary btn-number" type="button" data-type="plus" data-field="jumlah_es_lidah_buaya">+</button>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<br>
<?= $this->endSection() ?>
