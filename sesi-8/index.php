<?php
session_start();
require_once __DIR__ . '/koneksi.php';

function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function rp($value) { return 'Rp ' . number_format((float)$value, 0, ',', '.'); }
function input($key) { return isset($_GET[$key]) && is_string($_GET[$key]) ? trim($_GET[$key]) : ''; }
function linkTo($changes = []) {
    global $q, $kategori, $sort, $page;
    return 'index.php?' . http_build_query(array_merge(['q'=>$q,'kategori'=>$kategori,'sort'=>$sort,'page'=>$page], $changes));
}
function product($db, $id) {
    $stmt = $db->prepare('SELECT id,nama,harga,deskripsi,kategori,stok,(gambar IS NOT NULL) AS ada_gambar FROM produk WHERE id=?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row;
}

$q = input('q');
$kategori = input('kategori');
$sort = input('sort');
$orders = ['terbaru'=>'id DESC','murah'=>'harga ASC, id DESC','mahal'=>'harga DESC, id DESC','nama'=>'nama ASC, id DESC'];
if (!isset($orders[$sort])) $sort = 'terbaru';
$page = max(1, (int) input('page'));
$perPage = 10;
$_SESSION['evo8_cart'] = $_SESSION['evo8_cart'] ?? [];
$_SESSION['evo8_token'] = $_SESSION['evo8_token'] ?? bin2hex(random_bytes(32));
$cart = &$_SESSION['evo8_cart'];

// Stok yang tersedia bagi pengunjung ini = stok MySQL dikurangi isi keranjangnya.
// Belum ada pemotongan database sampai checkout berhasil.
function availableStock($p) {
    global $cart;
    return max(0, (int)$p['stok'] - (int)($cart[$p['id']] ?? 0));
}
function cartQuantity($p) {
    global $cart;
    return (int)($cart[$p['id']] ?? 0);
}

function checkoutDemo($db, $items) {
    if (!$items) throw new DomainException('Keranjang masih kosong.');
    // Urutan penguncian konsisten membantu mencegah deadlock antar checkout.
    ksort($items, SORT_NUMERIC);
    $db->begin_transaction();
    try {
        $total = 0;
        $units = 0;
        $read = $db->prepare('SELECT nama, harga, stok FROM produk WHERE id=? FOR UPDATE');
        $update = $db->prepare('UPDATE produk SET stok = stok - ? WHERE id=? AND stok >= ?');
        foreach ($items as $id => $qty) {
            $id = (int)$id;
            $qty = (int)$qty;
            if ($id < 1 || $qty < 1) throw new DomainException('Isi keranjang tidak valid.');
            $read->bind_param('i', $id);
            $read->execute();
            $result = $read->get_result();
            $item = $result->fetch_assoc();
            $result->free();
            if (!$item) throw new DomainException('Ada produk yang sudah tidak tersedia. Hapus dari keranjang.');
            if ((int)$item['stok'] < $qty) {
                throw new DomainException('Stok '.$item['nama'].' tidak mencukupi. Sesuaikan jumlah keranjang.');
            }
            $update->bind_param('iii', $qty, $id, $qty);
            $update->execute();
            if ($update->affected_rows !== 1) throw new DomainException('Stok berubah. Silakan coba kembali.');
            $total += (float)$item['harga'] * $qty;
            $units += $qty;
        }
        $read->close();
        $update->close();
        $db->commit();
        return ['total'=>$total, 'units'=>$units];
    } catch (Throwable $ex) {
        $db->rollback();
        throw $ex;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['evo8_token'], $token)) {
        http_response_code(403); exit('Permintaan tidak valid. Muat ulang halaman.');
    }
    $id = filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
    $action = $_POST['action'] ?? '';
    if ($action === 'checkout') {
        try {
            $nextToken = bin2hex(random_bytes(32));
            $receipt = checkoutDemo($koneksi, $cart);
            $cart = [];
            // Token baru mencegah pengiriman ulang formulir checkout lama.
            $_SESSION['evo8_token'] = $nextToken;
            $_SESSION['evo8_message'] = 'Checkout simulasi berhasil! '.$receipt['units'].' unit, total '.rp($receipt['total']).'. Stok database sudah diperbarui.';
        } catch (DomainException $ex) {
            $_SESSION['evo8_message'] = $ex->getMessage();
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $_SESSION['evo8_message'] = 'Checkout belum berhasil. Tidak ada pemotongan stok. Silakan coba lagi.';
        }
    } elseif ($id && $action === 'remove') {
        unset($cart[$id]);
        $_SESSION['evo8_message'] = 'Produk dihapus dari keranjang.';
    } elseif ($id && $action === 'add') {
        $p = product($koneksi, $id);
        if ($p && availableStock($p) > 0) {
            $cart[$id] = ($cart[$id] ?? 0) + 1;
            $_SESSION['evo8_message'] = 'Produk ditambahkan ke keranjang.';
        } else {
            $_SESSION['evo8_message'] = 'Stok produk tidak mencukupi.';
        }
    } elseif ($id && $action === 'minus') {
        if (($cart[$id] ?? 0) > 1) $cart[$id]--;
        else unset($cart[$id]);
        $_SESSION['evo8_message'] = 'Keranjang diperbarui.';
    }
    $next = ($action === 'checkout' || ($_POST['from_cart'] ?? '') === '1') ? ['view'=>'cart'] : [];
    header('Location: ' . linkTo($next), true, 303);
    exit;
}
$message = $_SESSION['evo8_message'] ?? '';
unset($_SESSION['evo8_message']);

// Kategori selalu diambil dari database agar sesuai data sesi 7.
$categories = $koneksi->query("SELECT DISTINCT kategori FROM produk WHERE kategori IS NOT NULL AND kategori <> '' ORDER BY kategori")->fetch_all(MYSQLI_ASSOC);
$totalAll = (int)$koneksi->query('SELECT COUNT(*) AS jumlah FROM produk')->fetch_assoc()['jumlah'];

// Filter kategori dan pencarian diproses oleh MySQL dengan prepared statements.
$where = " WHERE (? = '' OR kategori = ?) AND (? = '' OR nama LIKE ? OR deskripsi LIKE ?)";
$like = '%' . $q . '%';
$count = $koneksi->prepare('SELECT COUNT(*) AS jumlah FROM produk' . $where);
$count->bind_param('sssss',$kategori,$kategori,$q,$like,$like);
$count->execute();
$total = (int)$count->get_result()->fetch_assoc()['jumlah'];
$count->close();
$pages = max(1, (int)ceil($total/$perPage));
$page = min($page,$pages);
$offset = ($page-1)*$perPage;
$stmt = $koneksi->prepare('SELECT id,nama,harga,deskripsi,kategori,stok,(gambar IS NOT NULL) AS ada_gambar FROM produk' . $where . ' ORDER BY ' . $orders[$sort] . ' LIMIT ? OFFSET ?');
$stmt->bind_param('sssssii',$kategori,$kategori,$q,$like,$like,$perPage,$offset);
$stmt->execute();
$hasil = $stmt->get_result();

$view = input('view');
$detail = null;
if ($view === 'detail') {
    $detail = product($koneksi,(int) input('id'));
    if (!$detail) http_response_code(404);
}

function photo($p) {
    if ($p['ada_gambar']) {
        echo '<img loading="lazy" src="gambar.php?id='.e($p['id']).'" alt="'.e($p['nama']).'">';
    } else {
        echo '<div class="placeholder">Gambar belum tersedia</div>';
    }
}
function cartButton($p, $action = 'add', $label = '+ Keranjang', $fromCart = false) { ?>
    <form method="post" action="<?= e(linkTo()) ?>">
        <input type="hidden" name="token" value="<?= e($_SESSION['evo8_token']) ?>">
        <input type="hidden" name="id" value="<?= e($p['id']) ?>">
        <input type="hidden" name="action" value="<?= e($action) ?>">
        <?php if ($fromCart): ?><input type="hidden" name="from_cart" value="1"><?php endif; ?>
        <button type="submit" class="<?= $action === 'remove' ? 'outline' : 'button' ?>" <?= $action === 'add' && availableStock($p) <= 0 ? 'disabled' : '' ?>><?= e($label) ?></button>
    </form>
<?php } ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="description" content="Temukan makanan, minuman, dan camilan pilihan Evo Market.">
<title>Evo Market | Katalog Produk</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
  <div class="shell nav">
    <a href="index.php" class="brand"><img src="gambar.php?logo=1" alt="Evo Market"></a>
    <a class="cart-link" href="<?= e(linkTo(['view'=>'cart'])) ?>">Keranjang <span><?= e(array_sum($cart)) ?></span></a>
  </div>
</header>
<main class="shell">
<section class="hero">
  <div><p class="eyebrow">EVO MARKET</p><h1>Temukan produk favorit Anda.</h1><p>Aneka makanan, minuman dan camilan pilihan.</p><a class="hero-button" href="index.php#katalog">Lihat katalog</a></div>
  <aside><span>Produk dalam katalog</span><strong><?= e($totalAll) ?></strong><small>Terhubung ke database</small></aside>
</section>
<?php if ($message): ?><p class="notice" role="status"><?= e($message) ?></p><?php endif; ?>
<?php if ($view === 'detail'): ?>
<section class="panel">
<a class="back" href="<?= e(linkTo()) ?>">← Kembali ke katalog</a>
<?php if ($detail): ?>
<div class="detail">
  <div class="photo"><?php photo($detail); ?></div>
  <div><p class="category"><?= e($detail['kategori']) ?></p><h1><?= e($detail['nama']) ?></h1><p><?= nl2br(e($detail['deskripsi'])) ?></p><p class="price"><?= e(rp($detail['harga'])) ?></p><p>Stok tersedia: <strong><?= e(availableStock($detail)) ?></strong><?php if (cartQuantity($detail)): ?> · Dalam keranjang Anda: <?= e(cartQuantity($detail)) ?><?php endif; ?></p><?php cartButton($detail); ?></div>
</div>
<?php else: ?><p>Produk tidak ditemukan.</p><?php endif; ?>
</section>
<?php elseif ($view === 'cart'): ?>
<section class="panel">
<a class="back" href="<?= e(linkTo()) ?>">← Kembali ke katalog</a>
<h2>Keranjang belanja</h2>
<?php $grand = 0; $canCheckout = !empty($cart); foreach ($cart as $id=>$qty): $item = product($koneksi,(int)$id);
if (!$item): $canCheckout = false; ?>
<div class="cart-item"><div class="cart-info"><strong>Produk tidak tersedia</strong><p>Hapus produk ini sebelum checkout.</p></div><?php cartButton(['id'=>$id],'remove','Hapus',true); ?></div>
<?php continue; endif;
if ($qty > (int)$item['stok']) $canCheckout = false;
$sub = (float)$item['harga']*$qty; $grand += $sub; ?>
<div class="cart-item">
<div class="cart-info"><strong><?= e($item['nama']) ?></strong><p><?= e(rp($item['harga'])) ?> × <?= e($qty) ?> = <?= e(rp($sub)) ?></p><small>Stok tersedia untuk tambahan: <?= e(availableStock($item)) ?> unit.</small><?php if ($qty > (int)$item['stok']): ?><p>Stok saat ini hanya <?= e($item['stok']) ?>. Kurangi jumlah sebelum checkout.</p><?php endif; ?></div>
<div class="actions"><?php cartButton($item,'minus','−',true); cartButton($item,'add','+',true); cartButton($item,'remove','Hapus',true); ?></div>
</div>
<?php endforeach; ?>
<?php if (empty($cart)): ?><p>Keranjang masih kosong.</p><?php endif; ?>
<div class="cart-total">Total: <?= e(rp($grand)) ?></div>
<?php if (!empty($cart)): ?>
<form method="post" action="<?= e(linkTo()) ?>" onsubmit="return confirm('Checkout simulasi akan mengurangi stok MySQL. Lanjutkan?');" style="margin-top:16px">
  <input type="hidden" name="token" value="<?= e($_SESSION['evo8_token']) ?>">
  <input type="hidden" name="action" value="checkout">
  <input type="hidden" name="from_cart" value="1">
  <button class="button" type="submit" <?= !$canCheckout ? 'disabled' : '' ?>>Checkout simulasi</button>
</form>
<?php endif; ?>
<p class="muted">Simulasi tugas kuliah. Stok database berkurang setelah checkout berhasil. Tidak ada pembayaran sungguhan.</p>
</section>
<?php else: ?>
<section id="katalog" class="panel filters">
<h2>Katalog produk</h2>
<form class="filter-form" method="get" action="index.php">
<label>Cari produk<input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari nama atau deskripsi"></label>
<label>Kategori<select name="kategori"><option value="">Semua kategori</option><?php foreach ($categories as $c): ?><option value="<?= e($c['kategori']) ?>" <?= $kategori === $c['kategori'] ? 'selected' : '' ?>><?= e($c['kategori']) ?></option><?php endforeach; ?></select></label>
<label>Urutkan<select name="sort"><?php foreach (['terbaru'=>'Terbaru','murah'=>'Harga termurah','mahal'=>'Harga termahal','nama'=>'Nama A–Z'] as $v=>$label): ?><option value="<?= e($v) ?>" <?= $sort === $v ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select></label>
<button class="button" type="submit">Terapkan</button>
</form>
<nav class="chips" aria-label="Filter kategori">
<a class="<?= $kategori === '' ? 'active' : '' ?>" href="<?= e(linkTo(['kategori'=>'','page'=>1])) ?>">Semua produk</a>
<?php foreach ($categories as $c): ?><a class="<?= $kategori === $c['kategori'] ? 'active' : '' ?>" href="<?= e(linkTo(['kategori'=>$c['kategori'],'page'=>1])) ?>"><?= e($c['kategori']) ?></a><?php endforeach; ?>
</nav>
</section>
<div class="result"><p><?= $total ? e($offset+1).'–'.e(min($offset+$perPage,$total)) : '0' ?> dari <?= e($total) ?> produk</p><a href="index.php#katalog">Reset filter</a></div>
<section class="products" aria-label="Daftar produk">
<?php if ($total === 0): ?><div class="empty">Tidak ada produk yang sesuai. Coba kategori atau kata kunci lain.</div><?php endif; ?>
<?php while ($p = $hasil->fetch_assoc()): ?>
<article class="product">
<a class="photo" href="<?= e(linkTo(['view'=>'detail','id'=>$p['id']])) ?>"><?php photo($p); ?></a>
<div class="body"><p class="category"><?= e($p['kategori']) ?></p><h3><?= e($p['nama']) ?></h3><p class="desc"><?= e($p['deskripsi']) ?></p><p class="price"><?= e(rp($p['harga'])) ?></p><p class="stock">Stok tersedia: <?= e(availableStock($p)) ?><?php if (cartQuantity($p)): ?> · Dalam keranjang: <?= e(cartQuantity($p)) ?><?php elseif ((int)$p['stok'] <= 0): ?> · Stok habis<?php endif; ?></p>
<div class="actions"><a class="outline" href="<?= e(linkTo(['view'=>'detail','id'=>$p['id']])) ?>">Detail</a><?php cartButton($p); ?></div></div>
</article>
<?php endwhile; ?>
</section>
<?php if ($pages > 1): ?><nav class="pagination" aria-label="Halaman katalog"><?php for ($n=1;$n<=$pages;$n++): ?><a <?= $n===$page ? 'aria-current="page"' : '' ?> href="<?= e(linkTo(['page'=>$n])) ?>"><?= e($n) ?></a><?php endfor; ?></nav><?php endif; ?>
<?php endif; ?>
<section class="about"><h2>Tentang Evo Market</h2><p>Evo Market berpusat di Sumatera Utara, namun kini telah berkembang ke Riau, Jakarta, Bandung &amp; Surabaya.</p></section>
</main>
<footer>© <?= date('Y') ?> Evo Market · Yusuf Hanafiah · Sesi 8</footer>
</body>
</html>
<?php $stmt->close(); $koneksi->close(); ?>
