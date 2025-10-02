<?= $this->extend('layout/base.php') ?>
<?= $this->section('content') ?>
<h4 class="text-center my-4">Form Pemesanan untuk Meja <?= $meja_id ?>, Nama: <?= $nama ?></h4>
<div class="container">
    <div class="table-responsive small">
        <form method="post">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-dark">
                <tr>
                    <th scope="col"><input type="checkbox" id="select_all" class="form-check-input"> Pilih</th>
                    <th scope="col">Nama Makanan</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Total</th>
                    <th scope="col">Notes</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $totalHarga = 0;
                if (isset($cart)) : ?>
                    <?php foreach ($cart as $item) :
                        $totalItem = $item['jumlah'] * $item['harga'];
                        $totalHarga += $totalItem;
                        ?>
                        <tr>
                            <td><input type="checkbox" name="selected_items[]" value="<?= $item['id'] ?>" class="form-check-input item_checkbox"></td>
                            <td><?= $item['nama_makanan'] ?></td>
                            <td><?= $item['jumlah'] ?></td>
                            <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                            <td>Rp <?= number_format($totalItem, 0, ',', '.') ?></td>
                            <td><input type="text" name="notes[<?= $item['id'] ?>]" class="form-control"></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
                <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Total Pesanan:</th>
                    <th colspan="2">Rp <?= number_format($totalHarga, 0, ',', '.') ?></th>
                </tr>
                </tfoot>
            </table>
            <div class="text-center my-3">
                <a href="<?= base_url('/order/form') ?>" class="btn btn-danger btn-sm">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-box-arrow-down" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M3.5 10a.5.5 0 0 1-.5-.5v-8a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 0 0 1h2A1.5 1.5 0 0 0 14 9.5v-8A1.5 1.5 0 0 0 12.5 0h-9A1.5 1.5 0 0 0 2 1.5v8A1.5 1.5 0 0 0 3.5 11h2a.5.5 0 0 0 0-1z"/>
                <path fill-rule="evenodd" d="M7.646 15.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 14.293V5.5a.5.5 0 0 0-1 0v8.793l-2.146-2.147a.5.5 0 0 0-.708.708z"/>
                </svg>Order</a>

                <button type="submit" class="btn btn-success btn-sm" formaction="<?= base_url('/order/checkoutSelected/' . $meja_id . '/' . $customer_id) ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
                <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425z"/>
                </svg>Checkout</button>

                <button type="submit" class="btn btn-danger btn-sm" formaction="<?= base_url('/order/deleteSelected/' . $meja_id . '/' . $customer_id) ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                </svg>Delete</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
