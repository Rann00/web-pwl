<?= $this->extend('layout/base.php') ?>
<?= $this->section('content') ?>

<h4 class="text-center my-4">Daftar Semua Pesanan</h4>

<div class="container">
    <div class="table-responsive small">
        <table class="table table-striped table-hover table-bordered">
            <thead class="table-dark">
            <tr>
                <th scope="col">Meja ID</th>
                <th scope="col">Nama</th>
                <th scope="col">Nama Makanan</th>
                <th scope="col">Jumlah</th>
                <th scope="col">Harga</th>
                <th scope="col">Catatan</th>
                <th scope="col">Tanggal Pesanan</th>
            </tr>
            </thead>
            <tbody>
            <?php if (isset($orders) && !empty($orders)) : ?>
                <?php foreach ($orders as $order) : ?>
                    <tr>
                        <td><?= $order['meja_id'] ?></td>
                        <td><?= $order['nama'] ?></td>
                        <td><?= $order['nama_makanan'] ?></td>
                        <td><?= $order['jumlah'] ?></td>
                        <td>Rp <?= number_format($order['harga'], 0, ',', '.') ?></td>
                        <td><?= $order['notes'] ?></td>
                        <td><?= $order['order_date'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="7" class="text-center">Tidak ada pesanan ditemukan.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
