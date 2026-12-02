<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PesananSayaController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;

/*
|--------------------------------------------------------------------------
| Web Routes - Aplikasi Pemesanan Produk UMKM SYE_LAD
|--------------------------------------------------------------------------
*/

// 1. Tampilan Awal: Splash Screen lalu Redirect Sesuai Sesi Login
Route::get('/', function () {
    if (Auth::check()) {
        $targetUrl = Auth::user()->role === 'admin'
            ? route('admin.dashboard')
            : route('beranda');
    } else {
        session()->flash('skip_login_splash', true);
        $targetUrl = route('login');
    }

    return view('splash', compact('targetUrl'));
})->name('portal');

// 2. Autentikasi Pengguna (Login, Register, Logout)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
Route::post('/register/post', [AuthController::class, 'register'])->name('register.post');

Route::get('/admin/register', [AuthController::class, 'showAdminRegisterForm'])->name('admin.register');
Route::post('/admin/register', [AuthController::class, 'registerAdmin'])->name('admin.register.post');

Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');


// 3. Alur Fitur Sisi Pembeli / Pelanggan (Wajib Login & Role Pembeli/Pelanggan)
Route::middleware(['auth', 'role:pembeli,pelanggan'])->group(function () {
    // Beranda & Katalog Produk
    Route::get('/beranda', [PembeliController::class, 'beranda'])->name('beranda');
    Route::get('/produk', [PembeliController::class, 'produk'])->name('produk');

    // Keranjang Belanja
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang');
    Route::post('/keranjang/tambah', [KeranjangController::class, 'store'])->name('keranjang.tambah');
    Route::post('/keranjang/{id}/update', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/{id}', [KeranjangController::class, 'destroy'])->name('keranjang.hapus');

    // Checkout & Pembayaran QRIS
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/proses', [CheckoutController::class, 'proses'])->name('checkout.proses');

    // Riwayat & Status Pesanan Saya
    Route::get('/pesanan-saya', [PesananSayaController::class, 'index'])->name('pesanan');
    Route::post('/pesanan-saya/{id}/upload-bukti', [PesananSayaController::class, 'uploadBukti'])->name('pesanan.upload-bukti');
    Route::post('/pesanan-saya/{id}/selesai', [PesananSayaController::class, 'konfirmasiSelesai'])->name('pesanan.selesai');

    // Profil Akun Pembeli
    Route::get('/profil-saya', [PembeliController::class, 'profil'])->name('profil');
    Route::get('/profil', [PembeliController::class, 'profil'])->name('profil.alias');
    Route::post('/profil-saya/update', [PembeliController::class, 'updateProfil'])->name('profil.update');
});


// 4. Alur Fitur Sisi Administrator UMKM SYE_LAD (Wajib Login & Role Admin)
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard Utama Admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // Kelola Menu Produk (CRUD)
    Route::get('/produk', [AdminMenuController::class, 'index'])->name('admin.produk');
    Route::get('/produk/create', [AdminMenuController::class, 'create'])->name('admin.produk.create');
    Route::post('/produk', [AdminMenuController::class, 'store'])->name('admin.produk.store');
    Route::get('/produk/{id}/edit', [AdminMenuController::class, 'edit'])->name('admin.produk.edit');
    Route::put('/produk/{id}', [AdminMenuController::class, 'update'])->name('admin.produk.update');
    Route::delete('/produk/{id}', [AdminMenuController::class, 'destroy'])->name('admin.produk.destroy');
    Route::get('/produk/{id}', fn() => redirect()->route('admin.produk'));

    // Alias nama rute menu
    Route::get('/menu', fn() => redirect()->route('admin.produk'))->name('admin.menu.index');
    Route::get('/menu/create', [AdminMenuController::class, 'create'])->name('admin.menu.create');
    Route::post('/menu', [AdminMenuController::class, 'store'])->name('admin.menu.store');
    Route::get('/menu/{id}/edit', [AdminMenuController::class, 'edit'])->name('admin.menu.edit');
    Route::put('/menu/{id}', [AdminMenuController::class, 'update'])->name('admin.menu.update');
    Route::delete('/menu/{id}', [AdminMenuController::class, 'destroy'])->name('admin.menu.destroy');
    Route::get('/menu/{id}', fn() => redirect()->route('admin.produk'));

    // Kelola Pesanan Masuk & Verifikasi Pembayaran QRIS
    Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('admin.pesanan');
    Route::post('/pesanan/{id}/verifikasi', [AdminPesananController::class, 'verifikasiPembayaran'])->name('admin.pesanan.verifikasi');
    Route::post('/pesanan/{id}/status', [AdminPesananController::class, 'updateStatus'])->name('admin.pesanan.status');

    // Laporan Penjualan & Cetak Rekapitulasi Omset
    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('admin.laporan');
    Route::get('/laporan/cetak', [AdminLaporanController::class, 'cetak'])->name('admin.laporan.cetak');

    // Pratinjau Katalog Admin (Mode Pratinjau Khusus Admin)
    Route::get('/pratinjau', [AdminDashboardController::class, 'pratinjau'])->name('admin.pratinjau');

    // Update Profil Administrator
    Route::post('/profil/update', [AdminDashboardController::class, 'updateProfil'])->name('admin.profil.update');
});


// 5. Rute Khusus Perekaman / Pratinjau Antarmuka Bab 4 Laporan KP
Route::get('/preview-screen/{id}', function($id) {
    if ($id == 1) {
        // Splash Screen
        return view('splash');
    }
    
    if ($id == 2) {
        // Login Pembeli: hilangkan splash overlay sepenuhnya
        $html = view('auth.login')->render();
        $s_pos = strpos($html, '<div id="splashScreen"');
        $c_pos = strpos($html, '<div class="login-card">');
        if ($s_pos !== false && $c_pos !== false) {
            $html = substr($html, 0, $s_pos) . substr($html, $c_pos);
        }
        $html .= '<style>.splash-overlay { display: none !important; }</style>';
        return response($html);
    }
    
    if ($id == 3) {
        // Register Pembeli
        return view('auth.register');
    }
    
    if ($id == 4) {
        // Beranda Pembeli
        Auth::loginUsingId(2);
        $kategoris = App\Models\Kategori::all();
        $menus = App\Models\Menu::with('kategori')->get();
        $cartCount = App\Models\Keranjang::where('user_id', 2)->sum('jumlah') ?: 2;
        $activeKategori = 'Semua';
        $search = '';
        return view('pembeli.beranda', compact('kategoris', 'menus', 'cartCount', 'activeKategori', 'search'));
    }
    
    if ($id == 5) {
        // Katalog Menu Produk Pembeli
        Auth::loginUsingId(2);
        $kategoris = App\Models\Kategori::all();
        $menus = App\Models\Menu::with('kategori')->get();
        $cartCount = App\Models\Keranjang::where('user_id', 2)->sum('jumlah') ?: 2;
        return view('pembeli.produk', compact('kategoris', 'menus', 'cartCount'));
    }
    
    if ($id == 6) {
        // Modal Pemilihan Ukuran Cup: tampilkan modal modalPilihCup di atas katalog
        Auth::loginUsingId(2);
        $kategoris = App\Models\Kategori::all();
        $menus = App\Models\Menu::with('kategori')->get();
        $cartCount = App\Models\Keranjang::where('user_id', 2)->sum('jumlah') ?: 2;
        $html = view('pembeli.produk', compact('kategoris', 'menus', 'cartCount'))->render();
        
        // Tampilkan modalPilihCup
        $html = str_replace('<div class="modal fade" id="modalPilihCup"', '<div class="modal show" id="modalPilihCup" style="display: block !important; opacity: 1 !important; background: rgba(0,0,0,0.55) !important;"', $html);
        $html = str_replace('id="cupModalTitle" style="color: #9E4C52;">Pilih Varian Ukuran Cup', 'id="cupModalTitle" style="color: #9E4C52;">Salad Buah Saus Keju', $html);
        
        $cup_options = '
        <div style="display:flex; flex-direction:column; gap:8px;">
            <div style="padding:10px 14px; border:2px solid #A34E54; background:#FFF5F5; border-radius:12px; display:flex; justify-content:space-between; align-items:center;">
                <div><strong>Medium (350ml)</strong> <span class="badge" style="background:#A34E54; font-size:10px; color:#fff;">Populer</span><div style="font-size:11px; color:#666;">Porsi pas saus keju melimpah</div></div>
                <div style="font-weight:700; color:#A34E54;">Rp 20.000</div>
            </div>
            <div style="padding:10px 14px; border:1px solid #ddd; background:#fff; border-radius:12px; display:flex; justify-content:space-between; align-items:center;">
                <div><strong>Small (250ml)</strong><div style="font-size:11px; color:#666;">Porsi personal ringan</div></div>
                <div style="font-weight:700; color:#555;">Rp 15.000</div>
            </div>
            <div style="padding:10px 14px; border:1px solid #ddd; background:#fff; border-radius:12px; display:flex; justify-content:space-between; align-items:center;">
                <div><strong>Large (500ml)</strong><div style="font-size:11px; color:#666;">Porsi kenyang puas</div></div>
                <div style="font-weight:700; color:#555;">Rp 25.000</div>
            </div>
            <div style="padding:10px 14px; border:1px solid #ddd; background:#fff; border-radius:12px; display:flex; justify-content:space-between; align-items:center;">
                <div><strong>Family Pack (1000ml)</strong><div style="font-size:11px; color:#666;">Porsi keluarga hemat</div></div>
                <div style="font-weight:700; color:#555;">Rp 45.000</div>
            </div>
        </div>
        ';
        $html = str_replace('<div id="daftarOpsiCup"></div>', '<div id="daftarOpsiCup">' . $cup_options . '</div>', $html);
        $html = str_replace('id="cupQtyText">1</span>', 'id="cupQtyText">1</span>', $html);
        $html = str_replace('id="cupTotalHargaText">Rp 0</span>', 'id="cupTotalHargaText">Rp 20.000</span>', $html);
        return response($html);
    }
    
    if ($id == 7) {
        // Keranjang Belanja Pembeli
        Auth::loginUsingId(2);
        $keranjangs = App\Models\Keranjang::where('user_id', 2)->with('menu')->get();
        $totalBelanja = $keranjangs->sum('subtotal') ?: 40000;
        return view('pembeli.keranjang', compact('keranjangs', 'totalBelanja'));
    }
    
    if ($id == 8) {
        // Checkout & Pembayaran QRIS
        Auth::loginUsingId(2);
        $user = Auth::user();
        $keranjangs = App\Models\Keranjang::where('user_id', 2)->with('menu')->get();
        $totalBelanja = $keranjangs->sum('subtotal') ?: 40000;
        return view('pembeli.checkout', compact('keranjangs', 'totalBelanja', 'user'));
    }
    
    if ($id == 9) {
        // Riwayat Pesanan Saya
        Auth::loginUsingId(2);
        $status = 'semua';
        $pesanans = App\Models\Pesanan::where('user_id', 2)->with(['detailPesanan.menu', 'pembayaranQris'])->latest()->get();
        return view('pembeli.pesanan', compact('pesanans', 'status'));
    }
    
    if ($id == 10) {
        // Profil Akun Pembeli
        Auth::loginUsingId(2);
        return view('pembeli.profil');
    }
    
    if ($id == 11) {
        // Login Admin
        $html = view('auth.login')->render();
        $s_pos = strpos($html, '<div id="splashScreen"');
        $c_pos = strpos($html, '<div class="login-card">');
        if ($s_pos !== false && $c_pos !== false) {
            $html = substr($html, 0, $s_pos) . substr($html, $c_pos);
        }
        $admin_badge = '<div style="margin-bottom:14px;"><span style="background:#A34E54; color:#fff; padding:6px 16px; border-radius:20px; font-weight:800; font-size:12px; letter-spacing:0.5px;"><i class="bi bi-shield-lock-fill me-1"></i> PANEL KHUSUS ADMINISTRATOR</span></div>';
        $html = str_replace('Selamat Datang!', $admin_badge . 'Login Administrator', $html);
        $html = str_replace('value="admin"', 'value="admin" checked', $html);
        $html = str_replace('value="user" checked', 'value="user"', $html);
        $html = str_replace('>Masuk</button>', '>Masuk Panel Admin</button>', $html);
        $html .= '<style>.splash-overlay { display: none !important; }</style>';
        return response($html);
    }
    
    if ($id == 12) {
        // Dashboard Utama Admin
        Auth::loginUsingId(1);
        $controller = new App\Http\Controllers\Admin\DashboardController();
        return $controller->index();
    }
    
    if ($id == 13) {
        // Kelola Data Menu Produk (CRUD)
        Auth::loginUsingId(1);
        $controller = new App\Http\Controllers\Admin\MenuController();
        return $controller->index(request());
    }
    
    if ($id == 14) {
        // Modal Tambah Menu Produk Baru
        Auth::loginUsingId(1);
        $controller = new App\Http\Controllers\Admin\MenuController();
        $res = $controller->index(request())->render();
        $res = str_replace('<div class="modal fade" id="modalTambahMenu"', '<div class="modal show" id="modalTambahMenu" style="display: block !important; opacity: 1 !important; background: rgba(0,0,0,0.55) !important;"', $res);
        return response($res);
    }
    
    if ($id == 15) {
        // Kelola Pesanan & Verifikasi QRIS
        Auth::loginUsingId(1);
        $controller = new App\Http\Controllers\Admin\PesananController();
        return $controller->index(request());
    }
    
    if ($id == 16) {
        // Laporan Penjualan & Rekapitulasi
        Auth::loginUsingId(1);
        $controller = new App\Http\Controllers\Admin\LaporanController();
        return $controller->index(request());
    }
    
    if ($id == 17) {
        // Modal Konfirmasi Logout Admin
        Auth::loginUsingId(1);
        $controller = new App\Http\Controllers\Admin\DashboardController();
        $res = $controller->index()->render();
        $res = str_replace('<div class="modal fade" id="logoutModal"', '<div class="modal show" id="logoutModal" style="display: block !important; opacity: 1 !important; background: rgba(0,0,0,0.55) !important;"', $res);
        return response($res);
    }
    
    if ($id == 18) {
        // Modal Konfirmasi Logout Pembeli
        Auth::loginUsingId(2);
        $res = view('pembeli.profil')->render();
        $res = str_replace('<div class="modal fade" id="logoutModal"', '<div class="modal show" id="logoutModal" style="display: block !important; opacity: 1 !important; background: rgba(0,0,0,0.55) !important;"', $res);
        return response($res);
    }
    
    abort(404);
});


Route::get('/preview-diagram/flowmap-usulan', function() {
    $p = 'c:/Users/SYEIRA/Downloads/LKP/scratch/flowmap_usulan.html';
    return response(file_get_contents($p));
});

