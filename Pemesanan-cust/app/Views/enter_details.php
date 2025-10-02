<?= $this->extend('layout/base.php') ?>
<?= $this->section('content')?>
    <form action="<?= base_url('/order/startOrder') ?>" method="post">
        <label for="nama">Nama:</label>
        <input type="text" name="nama" required><br>
        <label for="meja_id">Meja ID:</label>
        <input type="text" name="meja_id" required><br>
        <label for="password">PIN</label>
        <input type="password" name="password" required><br>
        <button type="submit">Start Order</button>
    </form>
<?= $this->endSection() ?>

