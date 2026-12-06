<?php
require 'koneksi.php';

$pesan = "";
$tipePesan = "";
$hasil = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $itemsJson = $_POST['items_json'] ?? '[]';
    $items = json_decode($itemsJson, true);
    $bayar = filter_var($_POST['bayar'] ?? null, FILTER_VALIDATE_INT);

    if (!is_array($items) || count($items) === 0) {
        $pesan = "Keranjang belanja masih kosong. Pilih barang terlebih dahulu.";
        $tipePesan = "error";
    } elseif ($bayar === false || $bayar < 0) {
        $pesan = "Nominal uang pembayaran tidak valid.";
        $tipePesan = "error";
    } else {
        try {
            $koneksi->beginTransaction();

            $total = 0;
            $detailItems = [];

            foreach ($items as $item) {
                $id = filter_var($item['id'] ?? null, FILTER_VALIDATE_INT);
                $jumlah = filter_var($item['qty'] ?? null, FILTER_VALIDATE_INT);

                if (!$id || !$jumlah || $jumlah < 1) {
                    throw new Exception("Data barang di keranjang tidak valid.");
                }

                $stmt = $koneksi->prepare("SELECT * FROM barang WHERE id_barang = ? FOR UPDATE");
                $stmt->execute([$id]);
                $barang = $stmt->fetch();

                if (!$barang) {
                    throw new Exception("Salah satu barang tidak ditemukan.");
                }

                if ($jumlah > $barang['stok']) {
                    throw new Exception("Stok '{$barang['nama_barang']}' tidak mencukupi (tersisa {$barang['stok']}).");
                }

                $subtotal = $barang['harga'] * $jumlah;
                $total += $subtotal;

                $detailItems[] = [
                    'id_barang' => $id,
                    'nama_barang' => $barang['nama_barang'],
                    'harga' => $barang['harga'],
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal
                ];
            }

            if ($bayar < $total) {
                throw new Exception("Uang pembayaran kurang dari total belanja.");
            }

            $kembalian = $bayar - $total;

            $stmt = $koneksi->prepare("INSERT INTO penjualan (total, bayar, kembalian) VALUES (?, ?, ?)");
            $stmt->execute([$total, $bayar, $kembalian]);
            $idPenjualan = $koneksi->lastInsertId();

            $stmtDetail = $koneksi->prepare(
                "INSERT INTO detail_penjualan (id_penjualan, id_barang, jumlah, harga, subtotal) VALUES (?, ?, ?, ?, ?)"
            );
            $stmtStok = $koneksi->prepare("UPDATE barang SET stok = stok - ? WHERE id_barang = ?");

            foreach ($detailItems as $d) {
                $stmtDetail->execute([
                    $idPenjualan,
                    $d['id_barang'],
                    $d['jumlah'],
                    $d['harga'],
                    $d['subtotal']
                ]);
                $stmtStok->execute([$d['jumlah'], $d['id_barang']]);
            }

            $koneksi->commit();

            $hasil = [
                'id_penjualan' => $idPenjualan,
                'tanggal' => date('d/m/Y H:i'),
                'items' => $detailItems,
                'total' => $total,
                'bayar' => $bayar,
                'kembalian' => $kembalian
            ];

            $pesan = "Transaksi berhasil disimpan!";
            $tipePesan = "sukses";
        } catch (Exception $e) {
            if ($koneksi->inTransaction()) {
                $koneksi->rollBack();
            }
            $pesan = $e instanceof PDOException
                ? "Terjadi kesalahan pada database."
                : $e->getMessage();
            $tipePesan = "error";
        }
    }
}

$barangList = $koneksi->query(
    "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang ASC"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Minimarket POS - Transaksi Penjualan</title>
<style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }
    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        background-color: #f8f9fa;
        color: #111827;
        padding: 32px 16px;
        line-height: 1.5;
    }
    .pos-card {
        max-width: 780px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        border: 1px solid #f0f0f0;
        padding: 32px;
    }
    .pos-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 24px;
        border-bottom: 1px solid #f1f3f5;
        margin-bottom: 28px;
    }
    .brand {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .brand-icon {
        width: 46px;
        height: 46px;
        background-color: #d71920;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        flex-shrink: 0;
    }
    .brand-title {
        font-size: 19px;
        font-weight: 700;
        letter-spacing: 0.2px;
        color: #111827;
    }
    .brand-subtitle {
        font-size: 13px;
        color: #6b7280;
    }
    .header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .badge-live {
        background-color: #ecfdf5;
        color: #059669;
        font-size: 12px;
        font-weight: 600;
        padding: 6px 14px;
        border-radius: 999px;
        border: 1px solid #d1fae5;
    }
    .btn-nav {
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        color: #374151;
        background: #f3f4f6;
        padding: 7px 14px;
        border-radius: 999px;
        transition: background 0.15s;
    }
    .btn-nav:hover {
        background: #e5e7eb;
    }
    .section-title {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 16px;
        color: #111827;
    }
    .field-label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: #374151;
        margin-bottom: 8px;
    }
    .picker-row {
        display: flex;
        gap: 12px;
        margin-bottom: 24px;
    }
    .select-box {
        flex: 1;
        padding: 12px 16px;
        font-size: 14px;
        color: #111827;
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        outline: none;
        cursor: pointer;
    }
    .select-box:focus {
        border-color: #111827;
    }
    .btn-add {
        background-color: #0f1115;
        color: #ffffff;
        border: none;
        border-radius: 999px;
        padding: 0 22px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background 0.15s;
        white-space: nowrap;
    }
    .btn-add:hover {
        background-color: #272a30;
    }
    .cart-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 24px;
    }
    .cart-table th {
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f3f5;
    }
    .cart-table th:first-child { text-align: left; }
    .cart-table th:nth-child(2) { text-align: center; }
    .cart-table th:last-child { text-align: right; }

    .cart-table td {
        padding: 16px 0;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
    }
    .item-name {
        font-size: 14px;
        font-weight: 600;
        color: #111827;
    }
    .item-price {
        font-size: 12px;
        color: #6b7280;
        margin-top: 2px;
    }
    .qty-control {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
    }
    .btn-qty {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        color: #374151;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s;
    }
    .btn-qty:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }
    .qty-value {
        font-size: 14px;
        font-weight: 600;
        min-width: 16px;
        text-align: center;
    }
    .item-subtotal {
        text-align: right;
        font-size: 14px;
        font-weight: 600;
        color: #111827;
    }
    .empty-cart {
        text-align: center;
        padding: 28px 0;
        color: #9ca3af;
        font-size: 14px;
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }
    .total-label {
        font-size: 16px;
        font-weight: 700;
        color: #111827;
    }
    .total-amount {
        font-size: 22px;
        font-weight: 700;
        color: #111827;
    }
    .payment-group {
        margin-bottom: 20px;
    }
    .input-bayar {
        width: 100%;
        padding: 13px 16px;
        font-size: 15px;
        font-weight: 500;
        color: #111827;
        background-color: #f3f4f6;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        outline: none;
    }
    .input-bayar:focus {
        background-color: #ffffff;
        border-color: #111827;
    }
    .change-label {
        font-size: 15px;
        font-weight: 600;
        color: #111827;
    }
    .change-amount {
        font-size: 19px;
        font-weight: 700;
        color: #059669;
    }
    .change-amount.kurang {
        color: #dc2626;
    }
    .btn-submit {
        width: 100%;
        background-color: #0f1115;
        color: #ffffff;
        border: none;
        border-radius: 999px;
        padding: 15px 24px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-top: 8px;
        transition: background 0.15s;
    }
    .btn-submit:hover {
        background-color: #272a30;
    }
    .alert {
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 14px;
        margin-bottom: 20px;
        font-weight: 500;
    }
    .alert.sukses {
        background-color: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }
    .alert.error {
        background-color: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }
    .struk-box {
        margin-top: 28px;
        padding: 24px;
        background: #f9fafb;
        border: 1px dashed #d1d5db;
        border-radius: 12px;
    }
    .struk-header {
        text-align: center;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px dashed #d1d5db;
    }
    .struk-line {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        margin-bottom: 6px;
    }
    .struk-total {
        border-top: 1px dashed #d1d5db;
        margin-top: 10px;
        padding-top: 10px;
        font-weight: 700;
    }
       .btn-print {
        margin-top: 16px;
        width: 100%;
        padding: 11px;
        border-radius: 999px;
        border: 1px solid #111827;
        background: #ffffff;
        color: #111827;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-print:hover {
        background: #f3f4f6;
    }

    @media print {
        body * { visibility: hidden; }
        #area-struk, #area-struk * { visibility: visible; }
        #area-struk {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            border: none;
            background: #ffffff;
        }
        .btn-print { display: none; }
    }
</style>
</head>
<body>

<div class="pos-card">
    <div class="pos-header">
        <div class="brand">
            <div class="brand-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
            </div>
            <div>
                <div class="brand-title">MINIMARKET POS</div>
                <div class="brand-subtitle">Sistem Kasir &amp; Penjualan</div>
            </div>
        </div>
        <div class="header-actions">
            <a href="index.php" class="btn-nav">Daftar Barang</a>
            <span class="badge-live">Kasir Aktif</span>
        </div>
    </div>

    <?php if ($pesan !== ""): ?>
        <div class="alert <?= $tipePesan ?>">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <div class="section-title">Transaksi Penjualan</div>

    <label class="field-label" for="select-barang">Pilih Barang</label>
    <div class="picker-row">
        <select id="select-barang" class="select-box">
            <?php if (empty($barangList)): ?>
                <option value="">Stok barang kosong</option>
            <?php else: ?>
                <?php foreach ($barangList as $b): ?>
                    <option
                        value="<?= (int)$b['id_barang'] ?>"
                        data-nama="<?= htmlspecialchars($b['nama_barang']) ?>"
                        data-harga="<?= (int)$b['harga'] ?>"
                        data-stok="<?= (int)$b['stok'] ?>">
                        <?= htmlspecialchars($b['nama_barang']) ?> - Rp <?= number_format($b['harga'], 0, ',', '.') ?> (Stok: <?= (int)$b['stok'] ?>)
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
        <button type="button" class="btn-add" onclick="tambahKeKeranjang()">
            <span>+</span> Tambah
        </button>
    </div>

    <table class="cart-table">
        <thead>
            <tr>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody id="keranjang-body">
            <tr>
                <td colspan="3" class="empty-cart">Belum ada barang dipilih</td>
            </tr>
        </tbody>
    </table>

    <form method="POST" id="form-transaksi" onsubmit="return siapkanSubmit()">
        <input type="hidden" name="items_json" id="items_json">

        <div class="summary-row">
            <span class="total-label">Total Belanja</span>
            <span class="total-amount" id="tampil-total">Rp 0</span>
        </div>

        <div class="payment-group">
            <label class="field-label" for="input-bayar">Uang Pembayaran (Rp)</label>
            <input type="number" name="bayar" id="input-bayar" class="input-bayar" min="0" placeholder="0" oninput="hitungKembalian()" required>
        </div>

        <div class="summary-row">
            <span class="change-label">Kembalian</span>
            <span class="change-amount" id="tampil-kembalian">Rp 0</span>
        </div>

        <button type="submit" class="btn-submit">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                <rect x="6" y="14" width="12" height="8"></rect>
            </svg>
            Simpan &amp; Cetak Struk
        </button>
    </form>

    <?php if ($hasil): ?>
        <div class="struk-box" id="area-struk">
            <div class="struk-header">
                <strong>MINIMARKET POS</strong><br>
                <small>No. Nota #<?= str_pad($hasil['id_penjualan'], 5, '0', STR_PAD_LEFT) ?> &bull; <?= $hasil['tanggal'] ?></small>
            </div>
            <?php foreach ($hasil['items'] as $item): ?>
                <div class="struk-line">
                    <span><?= htmlspecialchars($item['nama_barang']) ?> (<?= $item['jumlah'] ?>x)</span>
                    <span>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                </div>
            <?php endforeach; ?>
            <div class="struk-line struk-total">
                <span>Total Belanja</span>
                <span>Rp <?= number_format($hasil['total'], 0, ',', '.') ?></span>
            </div>
            <div class="struk-line">
                <span>Tunai / Bayar</span>
                <span>Rp <?= number_format($hasil['bayar'], 0, ',', '.') ?></span>
            </div>
            <div class="struk-line">
                <span>Kembalian</span>
                <span>Rp <?= number_format($hasil['kembalian'], 0, ',', '.') ?></span>
            </div>
            <button type="button" class="btn-print" onclick="window.print()">Cetak Struk Sekarang</button>
        </div>
    <?php endif; ?>
</div>

<script>
    let keranjang = [];
    let totalBelanja = 0;

    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function tambahKeKeranjang() {
        const select = document.getElementById('select-barang');
        if (!select.value) return;

        const option = select.options[select.selectedIndex];
        const id = parseInt(select.value);
        const nama = option.getAttribute('data-nama');
        const harga = parseInt(option.getAttribute('data-harga'));
        const stok = parseInt(option.getAttribute('data-stok'));

        const existing = keranjang.find(item => item.id === id);
        if (existing) {
            if (existing.qty + 1 > stok) {
                alert('Jumlah melebihi stok tersedia (' + stok + ').');
                return;
            }
            existing.qty += 1;
        } else {
            keranjang.push({ id, nama, harga, stok, qty: 1 });
        }

        renderKeranjang();
    }

    function ubahJumlah(id, delta) {
        const index = keranjang.findIndex(item => item.id === id);
        if (index === -1) return;

        const baru = keranjang[index].qty + delta;
        if (baru <= 0) {
            keranjang.splice(index, 1);
        } else if (baru > keranjang[index].stok) {
            alert('Jumlah melebihi stok tersedia (' + keranjang[index].stok + ').');
            return;
        } else {
            keranjang[index].qty = baru;
        }

        renderKeranjang();
    }

    function renderKeranjang() {
        const tbody = document.getElementById('keranjang-body');
        tbody.innerHTML = '';
        totalBelanja = 0;

        if (keranjang.length === 0) {
            tbody.innerHTML = '<tr><td colspan="3" class="empty-cart">Belum ada barang dipilih</td></tr>';
        } else {
            keranjang.forEach(item => {
                const subtotal = item.harga * item.qty;
                totalBelanja += subtotal;

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>
                        <div class="item-name">${item.nama}</div>
                        <div class="item-price">${formatRupiah(item.harga)}</div>
                    </td>
                    <td style="text-align: center;">
                        <div class="qty-control">
                            <button type="button" class="btn-qty" onclick="ubahJumlah(${item.id}, -1)">&minus;</button>
                            <span class="qty-value">${item.qty}</span>
                            <button type="button" class="btn-qty" onclick="ubahJumlah(${item.id}, 1)">+</button>
                        </div>
                    </td>
                    <td class="item-subtotal">${formatRupiah(subtotal)}</td>
                `;
                tbody.appendChild(tr);
            });
        }

        document.getElementById('tampil-total').textContent = formatRupiah(totalBelanja);
        hitungKembalian();
    }

    function hitungKembalian() {
        const bayar = parseInt(document.getElementById('input-bayar').value) || 0;
        const elKembalian = document.getElementById('tampil-kembalian');

        if (bayar === 0 && totalBelanja === 0) {
            elKembalian.textContent = 'Rp 0';
            elKembalian.classList.remove('kurang');
            return;
        }

        const selisih = bayar - totalBelanja;
        if (selisih < 0) {
            elKembalian.textContent = 'Kurang ' + formatRupiah(Math.abs(selisih));
            elKembalian.classList.add('kurang');
        } else {
            elKembalian.textContent = formatRupiah(selisih);
            elKembalian.classList.remove('kurang');
        }
    }

       function siapkanSubmit() {
        if (keranjang.length === 0) {
            alert('Silakan tambahkan minimal 1 barang ke keranjang.');
            return false;
        }

        const bayar = parseInt(document.getElementById('input-bayar').value) || 0;
        if (bayar < totalBelanja) {
            alert('Uang pembayaran kurang dari total belanja.');
            return false;
        }

        document.getElementById('items_json').value = JSON.stringify(
            keranjang.map(i => ({ id: i.id, qty: i.qty }))
        );
        return true;
    }
