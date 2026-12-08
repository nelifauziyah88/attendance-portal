# Panduan Deployment Attendance Portal

Panduan ini untuk tim DevOps yang membangun dan menjalankan aplikasi dari source code repo ini menggunakan Podman, Docker, atau builder OCI lain. Repo belum menyediakan `Containerfile`/`Dockerfile`; pipeline dan image harus menyediakan langkah-langkah berikut.

## 1. Ringkasan kebutuhan

| Bagian | Kebutuhan |
| --- | --- |
| PHP | PHP 8.2 atau lebih baru yang didukung Composer; PHP 8.4 dapat digunakan dengan `composer.lock` saat ini |
| Database | PostgreSQL; ekstensi PHP `pdo_pgsql` wajib tersedia di runtime |
| Node.js untuk build aset | Node.js `^20.19.0` atau `>=22.12.0` sesuai versi Vite yang dikunci |
| Web server | PHP-FPM atau handler PHP production lain; document root harus mengarah ke direktori `public/` |
| Aset frontend | `public/build/manifest.json` beserta seluruh aset yang dirujuknya harus ada di image akhir |
| Storage | User proses PHP perlu izin tulis ke `storage/` dan `bootstrap/cache/` |

Lock Composer membatasi `endroid/qr-code` ke versi `6.0.x` supaya instalasi tetap cocok dengan PHP 8.2/8.4. Jangan menghapus atau mengabaikan `composer.lock` saat membuat image. Jika dependensi diperbarui, lakukan resolusi dan verifikasi lockfile pada PHP minimum yang ingin didukung.

## 2. Build image

Gunakan dua tahap build bila memungkinkan: tahap Node untuk menghasilkan aset Vite, tahap PHP/Composer untuk dependensi aplikasi, lalu salin hasilnya ke image runtime. Image final setidaknya harus berisi source aplikasi, `vendor/`, `public/build/`, dan konfigurasi server PHP yang mengarahkan request ke `public/index.php`.

Perintah berikut dijalankan dari root repo, baik di tahap build image maupun CI yang menghasilkan artifact untuk image:

```sh
composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader
npm ci
npm run build
```

Pastikan hasil build frontend ikut disalin ke image final. `public/build/` diabaikan oleh Git, jadi image yang hanya menyalin file tracked tanpa menjalankan `npm run build` akan kehilangan manifest Vite.

Jangan menjalankan `npm run dev` atau `php artisan serve` sebagai server production. Aplikasi memerlukan web server production seperti Nginx/Apache/Caddy yang terhubung ke PHP-FPM, atau image PHP production setara.

Contoh perintah build setelah tim menyediakan `Containerfile`:

```sh
podman build --pull=always -t attendance-portal:<tag> -f Containerfile .
```

Ganti `<tag>` dengan versi rilis atau commit SHA. Gunakan prinsip yang sama pada Docker atau builder OCI lain.

## 3. Konfigurasi environment runtime

Sediakan environment melalui secret store/platform deployment. Jangan memasukkan `.env` production atau secret ke Git maupun ke layer image.

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_KEY=<secret-stabil-untuk-aplikasi>
APP_URL=https://<domain-production>

DB_CONNECTION=pgsql
DB_HOST=<hostname-service-postgres>
DB_PORT=5432
DB_DATABASE=<nama-database>
DB_USERNAME=<username>
DB_PASSWORD=<password>

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
BYPASS_CHECKIN=<true-atau-false-sesuai-alur-acara>
INVITATION_BASE_URL=https://<url-publik-undangan>
INVITATION_CAPACITY=990

# Isi jika aplikasi harus mengirim email sungguhan
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=<hostname-smtp>
MAIL_PORT=587
MAIL_USERNAME=<username-smtp>
MAIL_PASSWORD=<password-smtp>
MAIL_FROM_ADDRESS=<alamat-pengirim>
MAIL_FROM_NAME="${APP_NAME}"
```

Untuk SMTP implicit TLS biasanya gunakan `MAIL_SCHEME=smtps` dengan port 465; ikuti nilai scheme/port yang diberikan penyedia email.

- Buat `APP_KEY` satu kali untuk instalasi ini, simpan di secret manager, lalu gunakan nilai yang sama pada semua replica dan release. Jangan membuat key baru setiap deployment.
- `APP_URL` harus memakai domain publik HTTPS. TLS biasanya dihentikan di ingress, reverse proxy, atau load balancer; koneksi internal proxy ke container dapat tetap memakai HTTP.
- `DB_HOST` harus menunjuk ke nama service PostgreSQL yang dapat dijangkau dari jaringan container. `localhost` di dalam container menunjuk ke container aplikasi itu sendiri.
- Pastikan image PHP mengaktifkan `pdo_pgsql`. Tanpa driver itu Laravel tidak dapat membuka koneksi PostgreSQL.
- Untuk lebih dari satu replica, penyimpanan session/cache berbasis file perlu storage bersama yang sesuai. Alternatifnya gunakan backend bersama seperti Redis atau database dan atur environment beserta extension-nya.
- Atur `INVITATION_BASE_URL` ke URL publik yang benar jika fitur undangan digunakan. Nilai contoh `.env.example` mengarah ke localhost.
- `MAIL_MAILER=log` hanya menulis pesan email ke log. Konfigurasikan SMTP atau mail transport production jika email harus benar-benar terkirim.
- `BYPASS_CHECKIN` menjadi nilai awal untuk mode alur yang disimpan di tabel `app_settings`. Setelah baris pengaturan dibuat, mengganti env saja tidak mengubah nilai tersimpan; gunakan kontrol mode di aplikasi atau prosedur perubahan data yang disetujui.

### Akses admin

Semua halaman dan aksi di bawah `/admin` memerlukan sesi login. Hanya halaman login yang terbuka tanpa autentikasi. Pastikan commit yang dideploy memuat proteksi `auth` di `routes/web.php` dan redirect guest di `bootstrap/app.php`. Jika aplikasi memakai route cache lama, bersihkan setelah deploy:

```sh
php artisan route:clear
```

Pastikan database memiliki akun admin yang kredensialnya diprovisikan dengan aman. Repo belum menyediakan alur pembuatan admin production yang aman. Jangan gunakan akun contoh `admin@seatrium` dengan password `admin` dari seeder; buat/provisikan akun production melalui prosedur internal yang aman. Setelah logout, akses URL admin langsung harus kembali diarahkan ke halaman login.

Jika perlu membuat key pertama kali, jalankan di lingkungan aman dengan konfigurasi aplikasi yang benar, lalu simpan outputnya sebagai secret:

```sh
php artisan key:generate --show
```

Jangan menampilkan nilai `APP_KEY` atau password database pada log pipeline.

## 4. Langkah release dan migrasi

Jalankan migrasi sebagai release task satu kali per versi deployment, bukan serentak di setiap replica:

```sh
php artisan migrate --force
```

Pastikan file migrasi terbaru ikut ada di source/artifact yang dideploy. Sebelum migrasi production, pastikan backup database dan prosedur pemulihannya tersedia. Setelah migrasi berhasil, rollout image aplikasi.

Jalankan Artisan dari direktori aplikasi di dalam container, dengan environment production dan secret runtime sudah tersedia.

### Pemeriksaan khusus database production

- Migration `2026_12_08_000001_add_spin_fields_to_master_attendance` menambah `total_points` dan `whatsapp_number` bila belum ada. Commit migration ini bersama kode yang memakai kolom tersebut; perubahan manual pada database saja tidak akan ikut ke environment lain.
- Migration `2026_12_08_000002_drop_full_name_add_persistent_flow_setting` menyalin `full_name` ke `name` hanya jika `name` kosong, lalu menghapus kolom `full_name`. Sebelum menjalankannya, pastikan tidak ada integrasi yang masih memakai kolom itu dan data `full_name` yang perlu dipertahankan sudah tersalin/di-backup.
- Migration `2026_12_08_000003_create_event_control_table` membuat tabel `event_control` yang dipakai halaman check-in. File ini harus ikut dalam commit/release agar migration berjalan pada database tujuan.
- Migration `2026_10_01_101701_add_current_stock_to_prizes_and_winner_to_lucky_spins_table` menambah kolom tanpa pemeriksaan `hasColumn`. Jika kolom tersebut pernah ditambahkan manual tetapi migration belum tercatat di tabel `migrations`, verifikasi schema dan riwayat migration sebelum menjalankannya.
- Migration dasar membuat tabel `master_attendance` dan tabel aplikasi lain. Jika database tujuan sudah memiliki tabel-tabel buatan DevOps tetapi belum memiliki riwayat migration Laravel yang sesuai, jangan langsung menjalankan migration dasar. Cocokkan schema dan tabel `migrations` lebih dulu agar tidak gagal karena tabel/kolom duplikat atau menimpa asumsi data.

Jangan jalankan `php artisan db:seed` secara otomatis di production. `DatabaseSeeder` memanggil seeder yang menghapus baris placeholder karyawan tertentu, memasukkan data karyawan contoh, dan membuat/memperbarui akun `admin@seatrium` dengan password default `admin`. Seed production perlu dipisahkan, ditinjau, dan diamankan terlebih dahulu.

## 5. Konfigurasi web dan filesystem

- Arahkan document root web server ke `public/`, bukan root repo.
- Teruskan request PHP ke `public/index.php` melalui PHP-FPM/handler production.
- Beri user PHP izin tulis ke `storage/` dan `bootstrap/cache/`.
- Pastikan proxy meneruskan host dan skema request dengan benar. Endpoint publik harus HTTPS, dan `APP_URL` harus cocok dengan URL publik.
- Jangan menyimpan upload atau data persisten hanya di filesystem container yang ephemeral. Gunakan volume persisten atau object storage untuk data yang perlu bertahan setelah container diganti.

## 6. Health check dan pemeriksaan setelah deploy

Laravel menyediakan endpoint health `GET /up`. Arahkan health check platform ke endpoint ini pada port HTTP yang dilayani web server di dalam container.

Checklist setelah deployment:

1. Container berjalan dan web server/PHP-FPM siap menerima request.
2. `GET /up` merespons sukses.
3. Halaman utama menghasilkan URL dengan host dan skema HTTPS production.
4. Halaman aplikasi dapat dimuat tanpa error Vite manifest; periksa bahwa `public/build/manifest.json` ada di image.
5. Aplikasi dapat terhubung ke PostgreSQL dan seluruh migrasi berstatus selesai.
6. Uji alur yang menggunakan session, upload, email, queue, dan integrasi eksternal sesuai konfigurasi production.

Untuk diagnosis container dengan Podman:

```sh
podman ps
podman logs --tail 200 <nama-atau-id-container>
podman inspect <nama-atau-id-container>
```

Jika startup gagal, gunakan error pertama dari log untuk membedakan masalah instalasi Composer, aset Vite, konfigurasi PHP/ekstensi, konektivitas database, izin filesystem, atau konfigurasi web server.
