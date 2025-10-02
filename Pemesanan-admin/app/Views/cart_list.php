<?= $this->extend('layout/base.php') ?>
<?= $this->section('content') ?>

<h4 class="text-center my-4">Daftar Semua Data Keranjang</h4>

<div class="container">
    <div class="table-responsive small">
        <table class="table table-striped table-hover table-bordered">
            <thead class="table-dark">
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Meja ID</th>
                <th scope="col">Nama</th>
                <th scope="col">Customer ID</th>
                <th scope="col">Nama Makanan</th>
                <th scope="col">Jumlah</th>
                <th scope="col">Harga</th>
                <th scope="col">Password</th>
                <th scope="col">Created At</th>
            </tr>
            </thead>
            <tbody>
            <?php if (isset($carts) && !empty($carts)) : ?>
                <?php foreach ($carts as $cart) : ?>
                    <tr>
                        <td><?= $cart['id'] ?></td>
                        <td><?= $cart['meja_id'] ?></td>
                        <td><?= $cart['nama'] ?></td>
                        <td><?= $cart['customer_id'] ?></td>
                        <td><?= $cart['nama_makanan'] ?></td>
                        <td><?= $cart['jumlah'] ?></td>
                        <td>Rp <?= number_format($cart['harga'], 0, ',', '.') ?></td>
                        <td><?= $cart['password'] ?></td>
                        <td><?= $cart['created_at'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data keranjang ditemukan.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
