<style>
    .product-img {
        width: 60px;
        height: auto;
    }

    .qty-control {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .qty-btn {
        width: 30px;
        height: 30px;
        text-align: center;
        padding: 0;
    }
</style>

<div class="container mb-3 mt-4">
    <h2 class="mb-4">Data Pesanan</h2>
    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th scope="col">Produk</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Total</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $total_pesanan = 0; ?>
                <?php foreach ($pesanan as $order): ?>
                    <?php $total_pesanan += $order['total_pesanan']; ?>
                    <?php foreach ($order['produk'] as $item): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="<?= $item['gambar'] ?>"
                                        alt="<?= htmlspecialchars($item['nama_produk']) ?>" class="me-3 product-img">
                                    <div>
                                        <strong><?= htmlspecialchars($item['nama_produk']) ?></strong><br>
                                        <small class="text-muted">
                                            Tanggal Pesanan: <?= date('d-m-Y H:i', strtotime($order['tanggal_pesanan'])) ?>
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>Rp <?= number_format($item['harga'] ?? 0) ?></td>
                            <td>
                                <span><?= $item['jumlah'] ?></span>
                            </td>
                            <td>Rp <?= number_format(($item['harga'] ?? 0) * $item['jumlah']) ?></td>
                            <td>
                                <button class="btn btn-secondary btn-sm" disabled>Pembayaran</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php endforeach; ?>

                <tr class="table-light ">
                    <td colspan="3" class="text-end "><strong>Total Keseluruhan:</strong></td>
                    <td><strong>Rp <?= number_format($total_pesanan) ?></strong></td>
                    <td>
                        <button class="btn btn-success btn-sm" disabled>Pembayaran</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
