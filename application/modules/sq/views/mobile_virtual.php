<?php
if (!function_exists('sq_mobile_e')) {
  function sq_mobile_e($value)
  {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
  }
}

$selected = NULL;
$page = isset($page) ? $page : 'dashboard';
$page_titles = array(
  'dashboard' => 'Menu',
  'produk' => 'Produk',
  'stok' => 'Stok',
  'daftar_sq' => 'Daftar SQ',
  'profil' => 'Profil'
);
$page_title = isset($page_titles[$page]) ? $page_titles[$page] : 'Sales Mobile';
if ($last_so != '' && is_array($recent)) {
  foreach ($recent as $item) {
    if ($item->SOANo == $last_so) {
      $selected = $item;
      break;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
  <link rel="shortcut icon" type="image/png" href="<?php echo base_url(); ?>assets/images/favicon.png" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: '#0b8fd6',
            ink: '#132238',
            amberline: '#f4b41a'
          },
          boxShadow: {
            soft: '0 18px 45px rgba(19, 34, 56, .12)'
          }
        }
      }
    }
  </script>
  <title>SQ Mobile Sales</title>
  <style>
    body {
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }

    .safe-bottom {
      padding-bottom: max(1rem, env(safe-area-inset-bottom));
    }
  </style>
</head>

<body class="min-h-screen bg-slate-100 text-ink">
  <main class="mx-auto min-h-screen w-full max-w-md bg-white pb-24 shadow-soft">
    <section class="relative overflow-hidden bg-gradient-to-br from-sky-700 via-brand to-cyan-500 px-4 pb-4 pt-4 text-white">
      <div class="absolute -right-20 -top-24 h-40 w-40 rounded-full border-[24px] border-white/10"></div>
      <div class="relative">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-3">
            <?php if ($is_logged_in && $page != 'dashboard') { ?>
              <button type="button" onclick="history.back()" class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white/15 text-lg font-black backdrop-blur">&lt;</button>
            <?php } else { ?>
              <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white">
                <img src="<?php echo base_url(); ?>assets/images/logo.png" class="h-7 w-7 object-contain" alt="ERP">
              </div>
            <?php } ?>
            <div>
              <p class="text-[11px] font-semibold uppercase tracking-[.16em] text-white/70">Sales Mobile</p>
              <h1 class="text-lg font-black leading-tight"><?php echo sq_mobile_e($is_logged_in ? $page_title : 'Login Sales'); ?></h1>
            </div>
          </div>
          <?php if ($is_logged_in) { ?>
            <a href="<?php echo $page == 'dashboard' ? $action_logout : $url_mobile_home; ?>" class="rounded-full bg-white/15 px-3 py-2 text-xs font-bold text-white backdrop-blur"><?php echo $page == 'dashboard' ? 'Logout' : 'Menu'; ?></a>
          <?php } ?>
        </div>

        <div class="mt-4">
          <?php if ($is_logged_in) { ?>
            <div class="flex items-center justify-between gap-3 rounded-2xl bg-white/12 px-3 py-2 backdrop-blur">
              <div class="min-w-0">
                <p class="truncate text-sm font-black"><?php echo sq_mobile_e($sales['sales_name']); ?></p>
                <p class="mt-0.5 text-xs font-semibold text-white/70">Kode <?php echo sq_mobile_e($sales['sales_id']); ?></p>
              </div>
              <div class="rounded-xl bg-white/15 px-3 py-1 text-xs font-black"><?php echo count($cart); ?> item</div>
            </div>
          <?php } else { ?>
            <p class="text-sm text-white/75">Login sales</p>
            <h2 class="mt-1 text-xl font-black leading-tight">Masuk untuk buat SQ mobile.</h2>
            <p class="mt-2 max-w-xs text-sm leading-6 text-white/75">Pilih barang, simpan SQ, lalu kasir scan QR/nomor SQ.</p>
          <?php } ?>
        </div>
      </div>
    </section>

    <section class="px-4 pt-4 safe-bottom">
      <?php if ($message != '') { ?>
        <div class="mb-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">
          <?php echo sq_mobile_e($message); ?>
        </div>
      <?php } ?>

      <?php if ($error != '') { ?>
        <div class="mb-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
          <?php echo sq_mobile_e($error); ?>
        </div>
      <?php } ?>

      <?php if (!$is_logged_in) { ?>
        <form method="post" action="<?php echo $action_login; ?>" class="rounded-3xl border border-slate-200 bg-white p-5 shadow-soft">
          <input type="hidden" name="deviceid" id="deviceid" value="">
          <label class="block">
            <span class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Kode Sales</span>
            <input name="username" type="text" required autocomplete="off" class="mt-2 h-12 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-base font-semibold uppercase outline-none transition focus:border-brand focus:bg-white focus:ring-4 focus:ring-sky-100" placeholder="Contoh: YK001">
          </label>
          <label class="mt-4 block">
            <span class="text-xs font-black uppercase tracking-[.14em] text-slate-400">PIN / NIK Sales</span>
            <input name="password" type="password" required autocomplete="off" class="mt-2 h-12 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-base font-semibold outline-none transition focus:border-brand focus:bg-white focus:ring-4 focus:ring-sky-100" placeholder="NIK/PIN sales">
          </label>
          <button type="submit" class="mt-6 h-12 w-full rounded-2xl bg-ink text-sm font-black uppercase tracking-[.12em] text-white shadow-lg shadow-slate-300 active:scale-[.99]">Masuk</button>
        </form>
      <?php } else { ?>
        <?php if ($page == 'dashboard') { ?>
          <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-soft">
            <div class="flex items-center justify-between gap-3">
              <div>
                <p class="text-xs font-black uppercase tracking-[.14em] text-brand">Menu utama</p>
                <h3 class="mt-1 text-xl font-black">Pilih aktivitas</h3>
              </div>
              <div class="rounded-2xl bg-slate-100 px-3 py-2 text-right">
                <p class="text-[10px] font-black uppercase tracking-[.14em] text-slate-400">Cart</p>
                <p class="text-sm font-black text-ink"><?php echo count($cart); ?> item</p>
              </div>
            </div>

            <div class="mt-5 grid grid-cols-2 gap-3">
              <a href="<?php echo $url_mobile_buat_sq; ?>" class="rounded-2xl border border-sky-100 bg-sky-50 p-4 active:scale-[.99]">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-brand text-sm font-black text-white">SQ</span>
                <p class="mt-4 text-base font-black text-ink">Buat SQ</p>
                <p class="mt-1 text-xs font-semibold leading-5 text-slate-500">Input virtual dan barang.</p>
              </a>
              <a href="<?php echo $url_mobile_daftar_sq; ?>" class="rounded-2xl border border-slate-200 bg-white p-4 active:scale-[.99]">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-ink text-sm font-black text-white">DS</span>
                <p class="mt-4 text-base font-black text-ink">Daftar SQ</p>
                <p class="mt-1 text-xs font-semibold leading-5 text-slate-500">Lihat SQ mobile sales.</p>
              </a>
              <a href="<?php echo $url_mobile_produk; ?>" class="rounded-2xl border border-slate-200 bg-white p-4 active:scale-[.99]">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amberline text-sm font-black text-ink">PR</span>
                <p class="mt-4 text-base font-black text-ink">Produk</p>
                <p class="mt-1 text-xs font-semibold leading-5 text-slate-500">Cari kode dan harga.</p>
              </a>
              <a href="<?php echo $url_mobile_stok; ?>" class="rounded-2xl border border-slate-200 bg-white p-4 active:scale-[.99]">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-500 text-sm font-black text-white">ST</span>
                <p class="mt-4 text-base font-black text-ink">Stok</p>
                <p class="mt-1 text-xs font-semibold leading-5 text-slate-500">Cek saldo barang.</p>
              </a>
            </div>

            <a href="<?php echo $url_mobile_profil; ?>" class="mt-3 flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4 active:scale-[.99]">
              <div>
                <p class="text-sm font-black text-ink">Profil Saya</p>
                <p class="mt-1 text-xs font-semibold text-slate-500"><?php echo sq_mobile_e($sales['sales_id']); ?> - <?php echo sq_mobile_e($sales['sales_name']); ?></p>
              </div>
              <span class="text-lg font-black text-brand">></span>
            </a>
          </div>
        <?php } elseif ($page == 'produk') { ?>
          <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-soft">
            <div class="flex items-center justify-between gap-3">
              <div>
                <p class="text-xs font-black uppercase tracking-[.14em] text-brand">Produk</p>
                <h3 class="mt-1 text-xl font-black">Cari Produk</h3>
              </div>
              <a href="<?php echo $url_mobile_home; ?>" class="rounded-2xl bg-slate-100 px-3 py-2 text-xs font-black text-slate-500">Menu</a>
            </div>
            <label class="mt-5 block">
              <span class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Kode / nama / merk</span>
              <input id="menuProductSearch" type="search" autocomplete="off" class="mt-2 h-12 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-base font-semibold outline-none transition focus:border-brand focus:bg-white focus:ring-4 focus:ring-sky-100" placeholder="Contoh: semen / pipa / cat">
            </label>
            <div id="menuProductResults" class="mt-4 space-y-2">
              <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-7 text-center text-sm font-semibold text-slate-400">
                Ketik minimal 2 huruf untuk mencari produk.
              </div>
            </div>
          </div>
        <?php } elseif ($page == 'stok') { ?>
          <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-soft">
            <div class="flex items-center justify-between gap-3">
              <div>
                <p class="text-xs font-black uppercase tracking-[.14em] text-brand">Stok</p>
                <h3 class="mt-1 text-xl font-black">Cek Stok Barang</h3>
              </div>
              <a href="<?php echo $url_mobile_home; ?>" class="rounded-2xl bg-slate-100 px-3 py-2 text-xs font-black text-slate-500">Menu</a>
            </div>
            <label class="mt-5 block">
              <span class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Kode / nama / merk</span>
              <input id="stockSearch" type="search" autocomplete="off" class="mt-2 h-12 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-base font-semibold outline-none transition focus:border-brand focus:bg-white focus:ring-4 focus:ring-sky-100" placeholder="Cari stok barang">
            </label>
            <div id="stockResults" class="mt-4 space-y-2">
              <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-7 text-center text-sm font-semibold text-slate-400">
                Ketik minimal 2 huruf untuk melihat stok.
              </div>
            </div>
          </div>
        <?php } elseif ($page == 'daftar_sq') { ?>
          <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-soft">
            <div class="mb-4 flex items-center justify-between gap-3">
              <div>
                <p class="text-xs font-black uppercase tracking-[.14em] text-brand">Daftar SQ</p>
                <h3 class="mt-1 text-xl font-black">Riwayat Mobile</h3>
              </div>
              <a href="<?php echo $url_mobile_home; ?>" class="rounded-2xl bg-slate-100 px-3 py-2 text-xs font-black text-slate-500">Menu</a>
            </div>

            <?php if (count($recent) == 0) { ?>
              <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-7 text-center text-sm font-semibold text-slate-400">
                Belum ada SQ mobile.
              </div>
            <?php } ?>

            <?php foreach ($recent as $item) { ?>
              <?php
              $ket = explode("\n", $item->SOKet);
              $virtual = str_replace('NO VIRTUAL: ', '', isset($ket[0]) ? $ket[0] : '');
              ?>
              <a href="<?php echo site_url('sq/mobile?page=buat_sq&so=' . $item->SOANo); ?>" class="mb-3 block rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <div class="flex items-start justify-between gap-4">
                  <div>
                    <p class="text-xs font-bold text-slate-400"><?php echo sq_mobile_e(tgl($item->SOTgl)); ?> <?php echo sq_mobile_e($item->SOJam); ?></p>
                    <p class="mt-1 text-lg font-black text-ink"><?php echo sq_mobile_e($item->SOANo); ?></p>
                    <p class="mt-1 text-sm font-bold text-slate-500"><?php echo sq_mobile_e($item->SOCsNm); ?></p>
                  </div>
                  <div class="rounded-2xl bg-white px-3 py-2 text-right">
                    <p class="text-[10px] font-black uppercase tracking-[.14em] text-slate-400">Virtual</p>
                    <p class="max-w-[120px] truncate text-sm font-black text-brand"><?php echo sq_mobile_e($virtual); ?></p>
                  </div>
                </div>
              </a>
            <?php } ?>
          </div>
        <?php } elseif ($page == 'profil') { ?>
          <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-soft">
            <div class="flex items-center justify-between gap-3">
              <div>
                <p class="text-xs font-black uppercase tracking-[.14em] text-brand">Profil Saya</p>
                <h3 class="mt-1 text-xl font-black"><?php echo sq_mobile_e($sales['sales_name']); ?></h3>
              </div>
              <a href="<?php echo $url_mobile_home; ?>" class="rounded-2xl bg-slate-100 px-3 py-2 text-xs font-black text-slate-500">Menu</a>
            </div>
            <div class="mt-5 space-y-3">
              <div class="rounded-2xl bg-slate-50 px-4 py-3">
                <p class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Kode sales</p>
                <p class="mt-1 text-base font-black text-ink"><?php echo sq_mobile_e($sales['sales_id']); ?></p>
              </div>
              <div class="rounded-2xl bg-slate-50 px-4 py-3">
                <p class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Nama sales</p>
                <p class="mt-1 text-base font-black text-ink"><?php echo sq_mobile_e($sales['sales_name']); ?></p>
              </div>
              <div class="rounded-2xl bg-slate-50 px-4 py-3">
                <p class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Device</p>
                <p class="mt-1 break-all text-sm font-bold text-slate-600"><?php echo sq_mobile_e(isset($sales['deviceid']) ? $sales['deviceid'] : '-'); ?></p>
              </div>
            </div>
          </div>
        <?php } else { ?>
          <div class="mb-3 flex items-center justify-between">
            <button type="button" onclick="history.back()" class="rounded-2xl bg-slate-100 px-3 py-2 text-xs font-black text-slate-600">Back</button>
            <a href="<?php echo $url_mobile_home; ?>" class="rounded-2xl bg-sky-50 px-3 py-2 text-xs font-black text-brand">Menu</a>
          </div>
          <?php if ($selected != NULL) { ?>
            <?php
            $virtual_line = explode("\n", $selected->SOKet);
            $virtual_label = str_replace('NO VIRTUAL: ', '', isset($virtual_line[0]) ? $virtual_line[0] : '');
            ?>
            <div class="rounded-2xl border border-sky-100 bg-sky-50 p-4 text-center shadow-soft">
              <p class="text-xs font-black uppercase tracking-[.16em] text-brand">SQ siap discan kasir</p>
              <div class="mx-auto mt-3 flex h-36 w-36 items-center justify-center rounded-2xl bg-white p-3 shadow-sm">
                <img src="<?php echo site_url('sq/cetak_qr/' . str_replace('/', '_', $selected->SOANo)); ?>" class="h-full w-full object-contain" alt="QR <?php echo sq_mobile_e($selected->SOANo); ?>">
              </div>
              <button type="button" data-copy="<?php echo sq_mobile_e($selected->SOANo); ?>" class="copy-btn mt-3 rounded-2xl bg-white px-4 py-2 text-xl font-black tracking-wide text-ink shadow-sm">
                <?php echo sq_mobile_e($selected->SOANo); ?>
              </button>
              <p class="mt-2 text-sm font-bold text-slate-500">Virtual: <?php echo sq_mobile_e($virtual_label); ?></p>
            </div>
          <?php } ?>

          <form id="headerForm" method="post" action="<?php echo $action_save; ?>" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-soft <?php echo $selected != NULL ? 'mt-4' : ''; ?>">
            <div class="flex items-start justify-between gap-3">
              <div>
                <p class="text-xs font-black uppercase tracking-[.14em] text-brand">Transaksi baru</p>
                <h3 class="mt-1 text-lg font-black">Header SQ</h3>
              </div>
              <div class="rounded-2xl bg-amber-50 px-3 py-2 text-right">
                <p class="text-[10px] font-black uppercase tracking-[.14em] text-amber-500">Total</p>
                <p class="text-sm font-black text-amber-700">Rp <?php echo rp($cart_total); ?></p>
              </div>
            </div>

            <label class="mt-4 block">
              <span class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Nomor virtual</span>
              <input name="virtual_no" type="text" inputmode="numeric" required autocomplete="off" class="mt-2 h-11 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-base font-black tracking-wide outline-none transition focus:border-brand focus:bg-white focus:ring-4 focus:ring-sky-100" placeholder="Contoh: 889901234567">
            </label>

            <input type="hidden" name="csno" id="csno" value="0000437">
            <input type="hidden" name="CsMbNo" id="CsMbNo">
            <input type="hidden" name="CsMbNm" id="CsMbNm">
            <input type="hidden" name="so_alamat" id="so_alamat">

            <label class="mt-4 block">
              <span class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Cari customer</span>
              <input id="customerSearch" type="search" autocomplete="off" class="mt-2 h-11 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm font-semibold outline-none transition focus:border-brand focus:bg-white focus:ring-4 focus:ring-sky-100" placeholder="Nama / no HP / kartu member">
            </label>
            <div id="customerResults" class="mt-3 space-y-2"></div>

            <div id="selectedCustomer" class="mt-3 rounded-2xl border border-slate-200 bg-slate-50 p-3">
              <p class="text-xs font-bold uppercase tracking-[.14em] text-slate-400">Customer</p>
              <p id="selectedCustomerName" class="mt-1 text-sm font-black text-ink">CASH PERORANGAN</p>
              <p id="selectedCustomerMeta" class="mt-1 text-xs font-semibold text-slate-500">Default customer tunai</p>
            </div>

            <label class="mt-4 block">
              <span class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Nama customer</span>
              <input name="customer_name" id="customer_name" type="text" autocomplete="off" value="CASH PERORANGAN" data-linked-name="CASH PERORANGAN" class="mt-2 h-11 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm font-semibold outline-none transition focus:border-brand focus:bg-white focus:ring-4 focus:ring-sky-100" placeholder="CASH PERORANGAN">
            </label>

            <label class="mt-4 block">
              <span class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Nomor HP</span>
              <input name="phone" id="phone" type="tel" autocomplete="off" class="mt-2 h-11 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm font-semibold outline-none transition focus:border-brand focus:bg-white focus:ring-4 focus:ring-sky-100" placeholder="Opsional">
            </label>

            <label class="mt-4 block">
              <span class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Catatan</span>
              <textarea name="note" rows="2" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-brand focus:bg-white focus:ring-4 focus:ring-sky-100" placeholder="Opsional"></textarea>
            </label>
          </form>

          <form id="barang" method="post" action="<?php echo $action_add_item; ?>" class="mt-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-soft">
            <input type="hidden" name="pdano" id="pdano">
            <input type="hidden" name="nett" id="nett">
            <div>
              <p class="text-xs font-black uppercase tracking-[.14em] text-brand">Barang</p>
              <h3 class="mt-1 text-lg font-black">Pilih Produk</h3>
            </div>

            <label class="mt-4 block">
              <span class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Cari barang</span>
              <input id="productSearch" type="search" autocomplete="off" class="mt-2 h-11 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm font-semibold outline-none transition focus:border-brand focus:bg-white focus:ring-4 focus:ring-sky-100" placeholder="Kode / nama / merk">
            </label>
            <div id="productResults" class="mt-3 space-y-2"></div>

            <div id="selectedProduct" class="mt-3 hidden rounded-2xl border border-sky-100 bg-sky-50 p-3">
              <p class="text-xs font-bold uppercase tracking-[.14em] text-brand">Terpilih</p>
              <p id="selectedName" class="mt-1 text-sm font-black text-ink"></p>
              <p id="selectedMeta" class="mt-1 text-xs font-semibold text-slate-500"></p>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-3">
              <label class="block">
                <span class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Qty</span>
                <input name="qty" type="number" min="0.01" step="0.01" required value="1" class="mt-2 h-11 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm font-black outline-none transition focus:border-brand focus:bg-white focus:ring-4 focus:ring-sky-100" placeholder="1">
              </label>
              <label class="block">
                <span class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Harga net</span>
                <input id="nettDisplay" type="text" inputmode="numeric" required class="mt-2 h-11 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm font-black outline-none transition focus:border-brand focus:bg-white focus:ring-4 focus:ring-sky-100" placeholder="0">
              </label>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-3">
              <label class="block">
                <span class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Diskon %</span>
                <input name="dis1" type="number" step="0.01" class="mt-2 h-11 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm font-semibold outline-none transition focus:border-brand focus:bg-white focus:ring-4 focus:ring-sky-100" placeholder="0">
              </label>
              <label class="block">
                <span class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Diskon Rp</span>
                <input name="disrp" type="number" step="1" class="mt-2 h-11 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm font-semibold outline-none transition focus:border-brand focus:bg-white focus:ring-4 focus:ring-sky-100" placeholder="0">
              </label>
            </div>
            <input type="hidden" name="dis2" value="0">
            <input type="hidden" name="dis3" value="0">

            <div class="mt-4 grid grid-cols-2 gap-3">
              <label class="block">
                <span class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Gudang</span>
                <select name="gudang" class="mt-2 h-11 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 text-xs font-bold outline-none transition focus:border-brand focus:bg-white focus:ring-4 focus:ring-sky-100">
                  <?php foreach ($gudang as $gd) { ?>
                    <option value="<?php echo sq_mobile_e($gd->GdKd); ?>"><?php echo sq_mobile_e($gd->GdKd . ' - ' . $gd->GdNm); ?></option>
                  <?php } ?>
                </select>
              </label>
              <label class="block">
                <span class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Kirim</span>
                <select name="kirim" class="mt-2 h-11 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 text-xs font-bold outline-none transition focus:border-brand focus:bg-white focus:ring-4 focus:ring-sky-100">
                  <option value="B">BWL</option>
                  <option value="K">KIRIM</option>
                  <option value="D">DO AMBIL</option>
                  <option value="I">INDENT / PESAN DULU</option>
                  <option value="P">PO by SO</option>
                </select>
                <p class="mt-1 text-[11px] font-semibold leading-4 text-slate-400">Stok kosong pilih INDENT.</p>
              </label>
            </div>

            <label class="mt-4 block">
              <span class="text-xs font-black uppercase tracking-[.14em] text-slate-400">PB / Keterangan kirim</span>
              <input name="pb" type="text" autocomplete="off" class="mt-2 h-11 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm font-semibold outline-none transition focus:border-brand focus:bg-white focus:ring-4 focus:ring-sky-100" placeholder="Opsional">
            </label>

            <button type="submit" class="mt-4 h-11 w-full rounded-2xl bg-ink text-sm font-black uppercase tracking-[.12em] text-white shadow-lg shadow-slate-300 active:scale-[.99]">Tambah Barang</button>
          </form>

          <div id="cart" class="mt-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-soft">
            <div class="flex items-center justify-between gap-3">
              <div>
                <p class="text-xs font-black uppercase tracking-[.14em] text-brand">Keranjang</p>
                <h3 class="mt-1 text-lg font-black"><?php echo count($cart); ?> item</h3>
              </div>
              <form method="post" action="<?php echo $action_clear_cart; ?>">
                <button type="submit" class="rounded-2xl bg-slate-100 px-3 py-2 text-xs font-black text-slate-500">Kosongkan</button>
              </form>
            </div>

            <?php if (count($cart) == 0) { ?>
              <div class="mt-4 rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-7 text-center text-sm font-semibold text-slate-400">
                Belum ada barang.
              </div>
            <?php } ?>

            <?php foreach ($cart as $idx => $item) { ?>
              <div class="mt-3 rounded-2xl border border-slate-200 bg-slate-50 p-3">
                <div class="flex items-start justify-between gap-3">
                  <div>
                    <p class="text-sm font-black text-ink"><?php echo sq_mobile_e($item['pdnm']); ?></p>
                    <p class="mt-1 text-xs font-semibold text-slate-500"><?php echo sq_mobile_e($item['pdano']); ?> - <?php echo sq_mobile_e($item['merk']); ?> - <?php echo sq_mobile_e($item['pdsat']); ?></p>
                    <div class="mt-2 flex flex-wrap items-center gap-2 text-xs font-bold">
                      <span class="rounded-full bg-white px-2 py-1 text-slate-500"><?php echo sq_mobile_e($item['gudang']); ?> / <?php echo sq_mobile_e($item['kirim']); ?></span>
                      <?php if ($item['kirim'] == 'I') { ?>
                        <span class="rounded-full bg-amber-100 px-2 py-1 text-amber-700">INDENT</span>
                      <?php } elseif (isset($item['stock_ready'])) { ?>
                        <span class="rounded-full bg-emerald-100 px-2 py-1 text-emerald-700">Ready <?php echo rp($item['stock_ready']); ?></span>
                      <?php } ?>
                    </div>
                  </div>
                  <form method="post" action="<?php echo $action_remove_item; ?>">
                    <input type="hidden" name="index" value="<?php echo $idx; ?>">
                    <button type="submit" class="rounded-xl bg-red-50 px-3 py-2 text-xs font-black text-red-600">Hapus</button>
                  </form>
                </div>
                <div class="mt-3 flex items-center justify-between border-t border-slate-200 pt-3 text-sm">
                  <span class="font-bold text-slate-500"><?php echo rp($item['qty']); ?> x Rp <?php echo rp($item['nett']); ?></span>
                  <strong>Rp <?php echo rp($item['total']); ?></strong>
                </div>
              </div>
            <?php } ?>

            <div class="mt-4 flex items-center justify-between rounded-2xl bg-ink px-4 py-3 text-white">
              <span class="text-sm font-bold text-white/70">Total SQ</span>
              <strong class="text-lg">Rp <?php echo rp($cart_total); ?></strong>
            </div>

            <button form="headerForm" type="submit" class="mt-3 h-12 w-full rounded-2xl bg-brand px-5 py-3 text-sm font-black uppercase tracking-[.12em] text-white shadow-lg shadow-sky-200 active:scale-[.99]">Simpan SQ & Buat QR</button>
          </div>

          <div class="mt-6">
            <div class="mb-3 flex items-center justify-between">
              <h3 class="text-base font-black">Riwayat SQ Mobile</h3>
              <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-500"><?php echo count($recent); ?> data</span>
            </div>

            <?php if (count($recent) == 0) { ?>
              <div class="rounded-3xl border border-dashed border-slate-200 bg-slate-50 px-5 py-8 text-center text-sm font-semibold text-slate-400">
                Belum ada SQ mobile.
              </div>
            <?php } ?>

            <?php foreach ($recent as $item) { ?>
              <?php
              $ket = explode("\n", $item->SOKet);
              $virtual = str_replace('NO VIRTUAL: ', '', isset($ket[0]) ? $ket[0] : '');
              ?>
              <a href="<?php echo site_url('sq/mobile?page=buat_sq&so=' . $item->SOANo); ?>" class="mb-3 block rounded-3xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                  <div>
                    <p class="text-xs font-bold text-slate-400"><?php echo sq_mobile_e(tgl($item->SOTgl)); ?> <?php echo sq_mobile_e($item->SOJam); ?></p>
                    <p class="mt-1 text-lg font-black text-ink"><?php echo sq_mobile_e($item->SOANo); ?></p>
                    <p class="mt-1 text-sm font-bold text-slate-500"><?php echo sq_mobile_e($item->SOCsNm); ?></p>
                  </div>
                  <div class="rounded-2xl bg-slate-100 px-3 py-2 text-right">
                    <p class="text-[10px] font-black uppercase tracking-[.14em] text-slate-400">Virtual</p>
                    <p class="max-w-[120px] truncate text-sm font-black text-brand"><?php echo sq_mobile_e($virtual); ?></p>
                  </div>
                </div>
              </a>
            <?php } ?>
          </div>
        <?php } ?>
      <?php } ?>
    </section>

    <?php if ($is_logged_in) { ?>
      <nav class="fixed bottom-0 left-1/2 z-30 w-full max-w-md -translate-x-1/2 border-t border-slate-200 bg-white/95 px-2 pb-[max(.5rem,env(safe-area-inset-bottom))] pt-2 shadow-[0_-12px_30px_rgba(15,23,42,.10)] backdrop-blur">
        <div class="grid grid-cols-6 gap-1 text-center">
          <a href="<?php echo $url_mobile_home; ?>" class="rounded-2xl px-1 py-2 <?php echo $page == 'dashboard' ? 'bg-sky-50 text-brand' : 'text-slate-500'; ?>">
            <span class="mx-auto flex h-7 w-7 items-center justify-center rounded-xl <?php echo $page == 'dashboard' ? 'bg-brand text-white' : 'bg-slate-100 text-slate-500'; ?> text-[10px] font-black">MN</span>
            <span class="mt-1 block text-[10px] font-black">Menu</span>
          </a>
          <a href="<?php echo $url_mobile_buat_sq; ?>" class="rounded-2xl px-1 py-2 <?php echo $page == 'buat_sq' ? 'bg-sky-50 text-brand' : 'text-slate-500'; ?>">
            <span class="mx-auto flex h-7 w-7 items-center justify-center rounded-xl <?php echo $page == 'buat_sq' ? 'bg-brand text-white' : 'bg-slate-100 text-slate-500'; ?> text-[10px] font-black">SQ</span>
            <span class="mt-1 block text-[10px] font-black">Buat</span>
          </a>
          <a href="<?php echo $url_mobile_daftar_sq; ?>" class="rounded-2xl px-1 py-2 <?php echo $page == 'daftar_sq' ? 'bg-sky-50 text-brand' : 'text-slate-500'; ?>">
            <span class="mx-auto flex h-7 w-7 items-center justify-center rounded-xl <?php echo $page == 'daftar_sq' ? 'bg-brand text-white' : 'bg-slate-100 text-slate-500'; ?> text-[10px] font-black">DS</span>
            <span class="mt-1 block text-[10px] font-black">Daftar</span>
          </a>
          <a href="<?php echo $url_mobile_produk; ?>" class="rounded-2xl px-1 py-2 <?php echo $page == 'produk' ? 'bg-sky-50 text-brand' : 'text-slate-500'; ?>">
            <span class="mx-auto flex h-7 w-7 items-center justify-center rounded-xl <?php echo $page == 'produk' ? 'bg-brand text-white' : 'bg-slate-100 text-slate-500'; ?> text-[10px] font-black">PD</span>
            <span class="mt-1 block text-[10px] font-black">Produk</span>
          </a>
          <a href="<?php echo $url_mobile_stok; ?>" class="rounded-2xl px-1 py-2 <?php echo $page == 'stok' ? 'bg-sky-50 text-brand' : 'text-slate-500'; ?>">
            <span class="mx-auto flex h-7 w-7 items-center justify-center rounded-xl <?php echo $page == 'stok' ? 'bg-brand text-white' : 'bg-slate-100 text-slate-500'; ?> text-[10px] font-black">ST</span>
            <span class="mt-1 block text-[10px] font-black">Stok</span>
          </a>
          <a href="<?php echo $url_mobile_profil; ?>" class="rounded-2xl px-1 py-2 <?php echo $page == 'profil' ? 'bg-sky-50 text-brand' : 'text-slate-500'; ?>">
            <span class="mx-auto flex h-7 w-7 items-center justify-center rounded-xl <?php echo $page == 'profil' ? 'bg-brand text-white' : 'bg-slate-100 text-slate-500'; ?> text-[10px] font-black">PR</span>
            <span class="mt-1 block text-[10px] font-black">Profil</span>
          </a>
        </div>
      </nav>
    <?php } ?>
  </main>

  <script type="text/javascript">
    uuid = function() {
      var u = 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g,
        function(c) {
          var r = Math.random() * 16 | 0,
            v = c == 'x' ? r : (r & 0x3 | 0x8);
          return v.toString(16);
        });
      return u;
    }

    getDeviceId = function() {
      var current = window.localStorage.getItem("_SQ_MOBILE_DEVICEID_")
      if (current) return current;
      var id = uuid();
      window.localStorage.setItem("_SQ_MOBILE_DEVICEID_", id);
      return id;
    }

    var deviceInput = document.getElementById("deviceid");
    if (deviceInput) {
      deviceInput.value = getDeviceId();
    }

    function formatNumber(value) {
      value = parseFloat(value || 0);
      return value.toLocaleString('en-US', {
        maximumFractionDigits: 2
      });
    }

    function numericOnly(value) {
      return (value || '').replace(/,/g, '');
    }

    function escapeHtml(value) {
      return String(value || '').replace(/[&<>"']/g, function(match) {
        return {
          '&': '&amp;',
          '<': '&lt;',
          '>': '&gt;',
          '"': '&quot;',
          "'": '&#039;'
        } [match];
      });
    }

    function firstFilled() {
      for (var i = 0; i < arguments.length; i++) {
        if (arguments[i]) return arguments[i];
      }
      return '';
    }

    var customerSearch = document.getElementById('customerSearch');
    var customerResults = document.getElementById('customerResults');
    var customerIdInput = document.getElementById('csno');
    var customerNameInput = document.getElementById('customer_name');
    var phoneInput = document.getElementById('phone');
    var memberNoInput = document.getElementById('CsMbNo');
    var memberNameInput = document.getElementById('CsMbNm');
    var addressInput = document.getElementById('so_alamat');
    var selectedCustomerName = document.getElementById('selectedCustomerName');
    var selectedCustomerMeta = document.getElementById('selectedCustomerMeta');
    var customerTimer = null;

    function setCustomer(item) {
      var phone = firstFilled(item.CsCP, item.CsTelp, item.CsCPDua);
      customerIdInput.value = item.CsANo || '0000437';
      customerNameInput.value = item.CsNm || 'CASH PERORANGAN';
      phoneInput.value = phone;
      memberNoInput.value = item.CsMbNo || '';
      memberNameInput.value = item.CsMbNm || '';
      addressInput.value = item.CsAlmt || '';
      customerNameInput.setAttribute('data-linked-name', item.CsNm || 'CASH PERORANGAN');
      selectedCustomerName.textContent = item.CsNm || 'CASH PERORANGAN';
      selectedCustomerMeta.textContent = (item.CsANo || '-') + ' / HP ' + (phone || '-') + ' / Member ' + (item.CsMbNo || '-');
      customerResults.innerHTML = '';
      customerSearch.value = (item.CsNm || '') + (phone ? ' - ' + phone : '');
    }

    if (customerSearch) {
      customerNameInput.addEventListener('input', function() {
        var linkedName = this.getAttribute('data-linked-name') || '';
        if (this.value.trim().toUpperCase() != linkedName.trim().toUpperCase()) {
          customerIdInput.value = '0000437';
          memberNoInput.value = '';
          memberNameInput.value = '';
          addressInput.value = '';
          selectedCustomerName.textContent = this.value.trim() || 'CASH PERORANGAN';
          selectedCustomerMeta.textContent = 'Customer manual / tunai';
        }
      });

      customerSearch.addEventListener('input', function() {
        clearTimeout(customerTimer);
        var keyword = this.value;
        if (keyword.length < 2) {
          customerResults.innerHTML = '';
          return;
        }

        customerTimer = setTimeout(function() {
          fetch('<?php echo $action_customer_search; ?>?q=' + encodeURIComponent(keyword))
            .then(function(response) {
              return response.json();
            })
            .then(function(json) {
              customerResults.innerHTML = '';
              if (!json.success || !json.data || json.data.length === 0) {
                customerResults.innerHTML = '<div class="rounded-2xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-400">Customer tidak ditemukan.</div>';
                return;
              }

              json.data.forEach(function(item) {
                var phone = firstFilled(item.CsCP, item.CsTelp, item.CsCPDua);
                var button = document.createElement('button');
                button.type = 'button';
                button.className = 'w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-left shadow-sm';
                button.innerHTML =
                  '<p class="text-sm font-black text-ink">' + escapeHtml(item.CsNm) + '</p>' +
                  '<p class="mt-1 text-xs font-semibold text-slate-500">' + escapeHtml(item.CsANo) + ' - HP ' + escapeHtml(phone || '-') + '</p>' +
                  '<p class="mt-2 text-xs font-bold text-brand">Member ' + escapeHtml(item.CsMbNo || '-') + ' ' + escapeHtml(item.CsMbNm || '') + '</p>';
                button.addEventListener('click', function() {
                  setCustomer(item);
                });
                customerResults.appendChild(button);
              });
            });
        }, 250);
      });
    }

    var searchInput = document.getElementById('productSearch');
    var resultBox = document.getElementById('productResults');
    var selectedProduct = document.getElementById('selectedProduct');
    var selectedName = document.getElementById('selectedName');
    var selectedMeta = document.getElementById('selectedMeta');
    var pdanoInput = document.getElementById('pdano');
    var nettInput = document.getElementById('nett');
    var nettDisplay = document.getElementById('nettDisplay');
    var searchTimer = null;

    if (nettDisplay) {
      nettDisplay.addEventListener('input', function() {
        nettInput.value = numericOnly(this.value);
      });
    }

    if (searchInput) {
      searchInput.addEventListener('input', function() {
        clearTimeout(searchTimer);
        var keyword = this.value;
        if (keyword.length < 2) {
          resultBox.innerHTML = '';
          return;
        }

        searchTimer = setTimeout(function() {
          fetch('<?php echo site_url('sq/mobile_product_search'); ?>?q=' + encodeURIComponent(keyword))
            .then(function(response) {
              return response.json();
            })
            .then(function(json) {
              resultBox.innerHTML = '';
              if (!json.success || !json.data || json.data.length === 0) {
                resultBox.innerHTML = '<div class="rounded-2xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-400">Barang tidak ditemukan.</div>';
                return;
              }

              json.data.forEach(function(item) {
                var button = document.createElement('button');
                button.type = 'button';
                button.className = 'w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-left shadow-sm';
                button.innerHTML =
                  '<p class="text-sm font-black text-ink">' + escapeHtml(item.PdNm) + '</p>' +
                  '<p class="mt-1 text-xs font-semibold text-slate-500">' + escapeHtml(item.PdANo) + ' - ' + escapeHtml(item.MrNm || '-') + ' - ' + escapeHtml(item.PdSat) + '</p>' +
                  '<div class="mt-2 flex items-center justify-between gap-3">' +
                  '<p class="text-sm font-black text-brand">Rp ' + formatNumber(item.PdHrgJKNet) + '</p>' +
                  '<p class="rounded-full ' + (parseFloat(item.stok_ready || 0) > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700') + ' px-2 py-1 text-xs font-black">Ready ' + formatNumber(item.stok_ready) + '</p>' +
                  '</div>';
                button.addEventListener('click', function() {
                  pdanoInput.value = item.PdANo;
                  nettInput.value = item.PdHrgJKNet;
                  nettDisplay.value = formatNumber(item.PdHrgJKNet);
                  selectedName.textContent = item.PdNm;
                  selectedMeta.textContent = item.PdANo + ' - ' + (item.MrNm || '-') + ' - ' + item.PdSat + ' - Ready ' + formatNumber(item.stok_ready) + (item.PdFormula == 'Y' ? ' - Formula' : '');
                  selectedProduct.classList.remove('hidden');
                  resultBox.innerHTML = '';
                  searchInput.value = item.PdANo + ' - ' + item.PdNm;
                });
                resultBox.appendChild(button);
              });
            });
        }, 250);
      });
    }

    var menuProductSearch = document.getElementById('menuProductSearch');
    var menuProductResults = document.getElementById('menuProductResults');
    var menuProductTimer = null;

    if (menuProductSearch) {
      menuProductSearch.addEventListener('input', function() {
        clearTimeout(menuProductTimer);
        var keyword = this.value;
        if (keyword.length < 2) {
          menuProductResults.innerHTML = '<div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-7 text-center text-sm font-semibold text-slate-400">Ketik minimal 2 huruf untuk mencari produk.</div>';
          return;
        }

        menuProductTimer = setTimeout(function() {
          fetch('<?php echo site_url('sq/mobile_product_search'); ?>?q=' + encodeURIComponent(keyword))
            .then(function(response) {
              return response.json();
            })
            .then(function(json) {
              menuProductResults.innerHTML = '';
              if (!json.success || !json.data || json.data.length === 0) {
                menuProductResults.innerHTML = '<div class="rounded-2xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-400">Produk tidak ditemukan.</div>';
                return;
              }

              json.data.forEach(function(item) {
                var row = document.createElement('div');
                row.className = 'rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm';
                row.innerHTML =
                  '<div class="flex items-start justify-between gap-3">' +
                  '<div><p class="text-sm font-black text-ink">' + escapeHtml(item.PdNm) + '</p>' +
                  '<p class="mt-1 text-xs font-semibold text-slate-500">' + escapeHtml(item.PdANo) + ' - ' + escapeHtml(item.MrNm || '-') + ' - ' + escapeHtml(item.PdSat) + '</p></div>' +
                  '<div class="text-right"><p class="whitespace-nowrap text-sm font-black text-brand">Rp ' + formatNumber(item.PdHrgJKNet) + '</p>' +
                  '<p class="mt-1 text-xs font-black ' + (parseFloat(item.stok_ready || 0) > 0 ? 'text-emerald-600' : 'text-amber-600') + '">Ready ' + formatNumber(item.stok_ready) + '</p></div>' +
                  '</div>';
                menuProductResults.appendChild(row);
              });
            });
        }, 250);
      });
    }

    var stockSearch = document.getElementById('stockSearch');
    var stockResults = document.getElementById('stockResults');
    var stockTimer = null;

    if (stockSearch) {
      stockSearch.addEventListener('input', function() {
        clearTimeout(stockTimer);
        var keyword = this.value;
        if (keyword.length < 2) {
          stockResults.innerHTML = '<div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-7 text-center text-sm font-semibold text-slate-400">Ketik minimal 2 huruf untuk melihat stok.</div>';
          return;
        }

        stockTimer = setTimeout(function() {
          fetch('<?php echo site_url('sq/mobile_stock_search'); ?>?q=' + encodeURIComponent(keyword))
            .then(function(response) {
              return response.json();
            })
            .then(function(json) {
              stockResults.innerHTML = '';
              if (!json.success || !json.data || json.data.length === 0) {
                stockResults.innerHTML = '<div class="rounded-2xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-400">Stok tidak ditemukan.</div>';
                return;
              }

              json.data.forEach(function(item) {
                var row = document.createElement('div');
                var warehouseHtml = '';
                var warehouses = item.gudang_stok || [];
                if (warehouses.length > 0) {
                  warehouseHtml = '<div class="mt-3 rounded-2xl border border-slate-100 bg-slate-50 p-3">' +
                    '<p class="text-[10px] font-black uppercase tracking-[.14em] text-slate-400">Per gudang</p>' +
                    '<div class="mt-2 space-y-2">';
                  warehouses.forEach(function(gudang) {
                    warehouseHtml +=
                      '<div class="flex items-center justify-between gap-3 rounded-xl bg-white px-3 py-2">' +
                      '<div class="min-w-0"><p class="text-xs font-black text-ink">' + escapeHtml(gudang.GdKd || gudang.GdANo || '-') + '</p>' +
                      '<p class="truncate text-[11px] font-semibold text-slate-400">' + escapeHtml(gudang.GdNm || '-') + '</p></div>' +
                      '<p class="whitespace-nowrap text-sm font-black ' + (parseFloat(gudang.stok || 0) > 0 ? 'text-emerald-700' : 'text-amber-700') + '">' + formatNumber(gudang.stok) + '</p>' +
                      '</div>';
                  });
                  warehouseHtml += '</div></div>';
                } else {
                  warehouseHtml = '<div class="mt-3 rounded-2xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-400">Tidak ada stok per gudang.</div>';
                }
                row.className = 'rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm';
                row.innerHTML =
                  '<p class="text-sm font-black text-ink">' + escapeHtml(item.PdNm) + '</p>' +
                  '<p class="mt-1 text-xs font-semibold text-slate-500">' + escapeHtml(item.PdANo) + ' - ' + escapeHtml(item.MrNm || '-') + ' - ' + escapeHtml(item.PdSat) + '</p>' +
                  '<div class="mt-3 grid grid-cols-3 gap-2 text-center">' +
                  '<div class="rounded-xl bg-emerald-50 px-2 py-2"><p class="text-[10px] font-black uppercase tracking-[.12em] text-emerald-600">Ready</p><p class="mt-1 text-sm font-black text-emerald-700">' + formatNumber(item.stok_ready) + '</p></div>' +
                  '<div class="rounded-xl bg-slate-50 px-2 py-2"><p class="text-[10px] font-black uppercase tracking-[.12em] text-slate-400">Total</p><p class="mt-1 text-sm font-black text-ink">' + formatNumber(item.total_stok) + '</p></div>' +
                  '<div class="rounded-xl bg-amber-50 px-2 py-2"><p class="text-[10px] font-black uppercase tracking-[.12em] text-amber-500">Booking</p><p class="mt-1 text-sm font-black text-amber-700">' + formatNumber(item.booking_stok) + '</p></div>' +
                  '</div>' +
                  warehouseHtml;
                stockResults.appendChild(row);
              });
            });
        }, 250);
      });
    }

    var copyButtons = document.querySelectorAll(".copy-btn");
    for (var i = 0; i < copyButtons.length; i++) {
      copyButtons[i].addEventListener("click", function() {
        var value = this.getAttribute("data-copy");
        if (navigator.clipboard) {
          navigator.clipboard.writeText(value);
        }
      });
    }
  </script>
</body>

</html>