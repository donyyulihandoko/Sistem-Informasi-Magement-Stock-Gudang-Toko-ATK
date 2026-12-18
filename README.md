<div align="center">
  <h1>📦 Stok Gudang Toko ATK</h1>
  <p><b>Audit-Ready Inventory Management System & Append-Only Stock Ledger</b></p>
  <p>
    <img src="https://img.shields.io/badge/PHP-%5E8.3-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP Version" />
    <img src="https://img.shields.io/badge/Laravel-11-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel Version" />
    <img src="https://img.shields.io/badge/Auth-Fortify-0EA5E9?style=flat-square" alt="Laravel Fortify" />
    <img src="https://img.shields.io/badge/RBAC-Spatie%20Permission-F59E0B?style=flat-square" alt="Spatie Permission" />
    <img src="https://img.shields.io/badge/Test-Pest%20PHP-10B981?style=flat-square" alt="Pest PHP" />
  </p>
</div>

<hr />

<h2>📌 Ringkasan Proyek</h2>
<p>
  <b>Stok Gudang Toko ATK</b> (<code>stok-gudang-toko-atk</code>) adalah aplikasi manajemen stok berbasis web yang dirancang <i>audit-ready</i> dengan riwayat mutasi <i>append-only</i> (<code>stock_movements</code>), kontrol konkurensi transaksi, <i>idempotency key</i>, otentikasi <b>Laravel Fortify</b>, kontrol akses multi-peran <b>Spatie Laravel Permission</b>, serta rekap mutasi barang per periode.
</p>

<hr />

<h2>🌿 Alur Branch & Merge</h2>
<p>
  Untuk saat ini, integrasi fitur dan penyempurnaan diarahkan ke branch <code>develop</code> terlebih dahulu (tidak langsung ke <code>main</code>) karena migrasi signed <code>quantity</code>, finalisasi <code>StockMovementSeeder</code>, serta kelengkapan feature test masih dalam proses. Setelah seluruh pengecekan lulus, barulah <code>develop</code> digabung ke <code>main</code>.
</p>
<pre><code>git checkout develop
git merge --no-ff <nama-branch-fitur>
git push origin develop</code></pre>

<hr />

<h2>🔑 Fitur Unggulan System</h2>

<h3>1. 🔒 Append-Only Ledger & Audit Integrity</h3>
<ul>
  <li><b>Immutable Movements:</b> Tabel <code>stock_movements</code> dikunci agar tidak bisa di-<i>update</i> atau dihapus (diblokir via <code>DomainException</code> di observer); koreksi dilakukan lewat mutasi <code>adjustment</code>.</li>
  <li><b>Concurrency Control:</b> Menggunakan <code>DB::transaction</code> dan <code>lockForUpdate()</code> pada <code>Item</code> sebelum menghitung <code>before_stock</code> serta <code>after_stock</code>.</li>
  <li><b>Idempotency Protection:</b> Pencegahan mutasi ganda akibat <i>double click</i> atau retry jaringan melalui <code>idempotency_key</code>.</li>
</ul>

<h3>2. 📊 Rekap Barang & Rekonsiliasi Stok</h3>
<ul>
  <li><b>Period Recap:</b> Agregat <code>SUM</code> per <code>item_id</code> untuk mutasi <code>in</code>, <code>out</code>, dan <code>adjustment</code> dengan filter rentang tanggal <code>from</code> / <code>to</code>.</li>
  <li><b>Snapshot vs Ledger:</b> Memisahkan saldo berjalan (<code>current_stock</code>) dari histori mutasi agar daftar barang cepat dan laporan audit tetap akurat.</li>
</ul>

<h3>3. 🛡️ Authentication & Role Access</h3>
<ul>
  <li><b>Laravel Fortify:</b> Alur autentikasi sesi pengguna.</li>
  <li><b>Spatie Permission:</b> Pembatasan akses peran (seperti <code>staff_warehouse</code>) pada controller serta <code>ItemPolicy</code>.</li>
</ul>

<h3>4. 🧪 Architecture & Automated Testing</h3>
<ul>
  <li><b>Service–Repository Pattern:</b> Pemisahan validasi (<code>FormRequest</code>), bisnis proses (<code>StockMovementServiceImpl</code>), dan akses data (<code>StockMovementRepositoryImpl</code>, <code>ItemRepositoryImpl</code>).</li>
  <li><b>Pest Test Suite:</b> Pengujian unit & feature berbasis SQLite <code>:memory:</code> (<code>RefreshDatabase</code>).</li>
</ul>

<hr />

<h2>🗄️ Database Schema & Relasi Entitas</h2>
<table>
  <thead>
    <tr>
      <th>Nama Tabel</th>
      <th>Kolom Utama / Attributes</th>
      <th>Keterangan & Relasi Data</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><b>users</b></td>
      <td><code>id</code>, <code>name</code>, <code>email</code>, <code>password</code></td>
      <td>Data akun pengguna yang diautentikasi via Laravel Fortify.</td>
    </tr>
    <tr>
      <td><b>items</b></td>
      <td><code>id</code>, <code>code</code>, <code>name</code>, <code>current_stock</code></td>
      <td>Master data barang ATK dan saldo stok berjalan.</td>
    </tr>
    <tr>
      <td><b>stock_movements</b></td>
      <td><code>id</code>, <code>item_id</code>, <code>user_id</code>, <code>type</code>, <code>quantity</code>, <code>before_stock</code>, <code>after_stock</code>, <code>note</code>, <code>idempotency_key</code>, <code>created_at</code></td>
      <td>
        Jurnal mutasi <i>append-only</i> (<code>in</code>, <code>out</code>, <code>adjustment</code>).
        <br />• <code>item_id</code> → FK ke <code>items(id)</code>
        <br />• <code>user_id</code> → FK ke <code>users(id)</code>
      </td>
    </tr>
    <tr>
      <td><b>Spatie System Tables</b></td>
      <td><code>roles</code>, <code>permissions</code>, <code>model_has_roles</code>, <code>model_has_permissions</code></td>
      <td>Manajemen peran dan hak akses (Spatie Laravel Permission).</td>
    </tr>
  </tbody>
</table>

<hr />

<h2>🛠️ Tech Stack & Dependencies</h2>
<table>
  <thead>
    <tr>
      <th>Kategori</th>
      <th>Teknologi / Package</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><b>Backend Framework</b></td>
      <td>PHP ^8.3 (Laravel Herd), Laravel 11</td>
    </tr>
    <tr>
      <td><b>Authentication & RBAC</b></td>
      <td>Laravel Fortify, Spatie Laravel Permission</td>
    </tr>
    <tr>
      <td><b>Frontend UI</b></td>
      <td>Blade Templates, Tailwind CSS</td>
    </tr>
    <tr>
      <td><b>Database</b></td>
      <td>MySQL (dev/prod), SQLite <code>:memory:</code> (testing)</td>
    </tr>
    <tr>
      <td><b>Testing & QA</b></td>
      <td>Pest PHP</td>
    </tr>
  </tbody>
</table>

<hr />

<h2>🌐 Routes & Endpoints Utama</h2>
<table>
  <thead>
    <tr>
      <th>Method</th>
      <th>Endpoint</th>
      <th>Handler / Controller</th>
      <th>Fungsi</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><code>GET</code></td>
      <td><code>/stock-movements</code></td>
      <td><code>StockMovementController@index</code></td>
      <td>Daftar riwayat mutasi stok <i>append-only</i>.</td>
    </tr>
    <tr>
      <td><code>GET</code> / <code>POST</code></td>
      <td><code>/stock-movements/create</code>, <code>/stock-movements</code></td>
      <td><code>StockMovementController@create</code>, <code>@store</code></td>
      <td>Form dan penyimpanan mutasi baru (tervalidasi <code>FormRequest</code>).</td>
    </tr>
    <tr>
      <td><code>GET</code></td>
      <td><code>/stock-movements/recap</code></td>
      <td><code>StockMovementController@recap</code></td>
      <td>Rekap mutasi barang per periode (<code>from</code> / <code>to</code>).</td>
    </tr>
  </tbody>
</table>

<hr />

<h2>⚙️ 1. Cara Menjalankan</h2>
<ol>
  <li>
    <b>Tech stack dan versi:</b> PHP 8.3+ (PHP 8.4/8.5 di Laravel Herd), Laravel 11, Laravel Fortify, Spatie Laravel Permission, Blade, Tailwind CSS, MySQL, SQLite <code>:memory:</code>, Pest PHP.
  </li>
  <li>
    <b>Prasyarat yang harus terinstall:</b> PHP 8.3+ (<code>pdo_mysql</code>, <code>pdo_sqlite</code>, <code>mbstring</code>, <code>openssl</code>), Composer, Node.js & npm, MySQL Server atau Laravel Herd.
  </li>
  <li>
    <b>Clone repository, fetch, dan pindah ke branch <code>develop</code>:</b>
    <pre><code>git clone <url-repo-kamu> stok-gudang-toko-atk
cd stok-gudang-toko-atk
git fetch origin
git checkout develop</code></pre>
  </li>
  <li>
    <b>Install dependensi backend & frontend (urutan setup awal):</b>
    <pre><code>composer install
composer dump-autoload
npm install
npm run build</code></pre>
  </li>
  <li>
    <b>Cara mengisi konfigurasi (.env):</b>
    <pre><code>cp .env.example .env
php artisan key:generate</code></pre>
    <p>Sesuaikan <code>DB_CONNECTION=mysql</code>, <code>DB_DATABASE=stok_gudang_toko_atk</code>, <code>DB_USERNAME</code>, dan <code>DB_PASSWORD</code>.</p>
  </li>
  <li>
    <b>Cara menyiapkan database:</b>
    <pre><code>php artisan migrate --seed</code></pre>
  </li>
  <li>
    <b>Cara menjalankan aplikasi:</b>
    <pre><code>php artisan serve</code></pre>
    <p>Atau akses langsung lewat domain Laravel Herd; untuk menjalankan test gunakan <code>./vendor/bin/pest</code>.</p>
  </li>
</ol>

<hr />

<h2>👤 2. Akun Uji Coba</h2>
<table>
  <thead>
    <tr>
      <th>Role</th>
      <th>Email</th>
      <th>Password</th>
      <th>Yang bisa dilakukan</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><b>Staff Warehouse 1 (<code>staff_warehouse</code>)</b></td>
      <td><code>staff1@gmail.com</code></td>
      <td><code>password</code></td>
      <td>CRUD data barang (<code>items</code>) serta mencatat dan melihat mutasi stok (<code>stock_movements</code>: <code>in</code>, <code>out</code>, <code>adjustment</code>).</td>
    </tr>
    <tr>
      <td><b>Staff Warehouse 2 (<code>staff_warehouse</code>)</b></td>
      <td><code>staff2@gmail.com</code></td>
      <td><code>password</code></td>
      <td>CRUD data barang (<code>items</code>) serta mencatat dan melihat mutasi stok (<code>stock_movements</code>: <code>in</code>, <code>out</code>, <code>adjustment</code>).</td>
    </tr>
    <tr>
      <td><b>Staff Warehouse 3 (<code>staff_warehouse</code>)</b></td>
      <td><code>staff3@gmail.com</code></td>
      <td><code>password</code></td>
      <td>CRUD data barang (<code>items</code>) serta mencatat dan melihat mutasi stok (<code>stock_movements</code>: <code>in</code>, <code>out</code>, <code>adjustment</code>).</td>
    </tr>
  </tbody>
</table>
<p><i>*Password mengikuti default <code>UserFactory</code> (biasanya <code>password</code>); sesuaikan bila seeder/factory memakai nilai berbeda.</i></p>

<hr />

<h2>🧭 3. Keputusan dan Asumsi</h2>
<p>
  <b>Kenapa memilih kasus ini:</b> Operasional gudang ATK rentan selisih stok akibat pencatatan ganda, koreksi manual tanpa jejak, dan <i>race condition</i> saat pencatatan bersamaan. Pendekatan <i>append-only ledger</i> dengan Service–Repository pattern, Laravel Fortify, dan Spatie Laravel Permission menjaga integritas audit sekaligus mempermudah kontrol akses.
</p>
<table>
  <thead>
    <tr>
      <th>Hal yang kurang jelas</th>
      <th>Keputusan saya</th>
      <th>Alasannya</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>Edit/hapus mutasi lama saat salah input</td>
      <td>Blokir update/delete via <code>DomainException</code> di observer; koreksi lewat <code>adjustment</code></td>
      <td>Menjaga histori audit tetap <i>immutable</i>.</td>
    </tr>
    <tr>
      <td>Cegah mutasi ganda akibat <i>double click</i> / retry</td>
      <td>Validasi <code>idempotency_key</code> sebelum dan di dalam <code>DB::transaction</code></td>
      <td>Menjamin operasi <code>recordMovement</code> bersifat <i>idempotent</i>.</td>
    </tr>
    <tr>
      <td>Konsistensi stok saat transaksi paralel</td>
      <td><code>DB::transaction</code> + <code>lockForUpdate()</code> pada <code>Item</code> sebelum hitung stok</td>
      <td>Mencegah <i>lost update</i> dan stok minus.</td>
    </tr>
    <tr>
      <td>Rekap stok per periode</td>
      <td>Pisahkan <code>current_stock</code> di <code>items</code> dengan agregat <code>SUM</code> berfilter <code>from</code>/<code>to</code></td>
      <td>Cepat untuk daftar barang dan akurat untuk rekonsiliasi.</td>
    </tr>
  </tbody>
</table>

<hr />

<h2>🚧 4. Yang Belum Selesai</h2>
<ul>
  <li><b>Migrasi signed <code>quantity</code> & seeder:</b> Penyesuaian tipe kolom <code>quantity</code> menjadi signed integer di MySQL untuk koreksi negatif (<code>adjustment</code>) serta finalisasi <i>backdated <code>created_at</code></i> pada <code>StockMovementSeeder</code>.</li>
  <li><b>Kelengkapan Pest feature test:</b> Pengujian seluruh route <code>StockMovementController</code> (<code>index</code>, <code>create</code>, <code>store</code>, <code>recap</code>), <code>StockMovementRecapRequest</code>, dan skenario lintas peran pada <code>ItemPolicy</code>.</li>
  <li><b>Ekspor laporan:</b> Fitur ekspor rekap stok per periode (CSV/PDF) belum tersedia.</li>
</ul>

<hr />

<h2>📝 Lisensi</h2>
<p>Proyek ini bersifat terbuka dan dikembangkan di bawah lisensi <a href="LICENSE">MIT License</a>.</p>
