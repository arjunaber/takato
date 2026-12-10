# Takato

Situs publik, reservasi Takato House, dan POS. Proyek memakai Laravel 12 serta mendukung PHP 8.2 dan 8.3. Gunakan MySQL atau MariaDB untuk data aplikasi.

## Jalankan lokal

Buat database kosong bernama takato_local dan cocokkan pengaturannya dengan .env.example. Dari root proyek, jalankan perintah berikut. Lewati Copy-Item jika .env lokal sudah ada.

    Copy-Item .env.example .env
    composer install
    php artisan key:generate
    php artisan migrate
    php artisan serve

Untuk login pertama, isi TAKATO_OWNER_EMAIL dan TAKATO_OWNER_PASSWORD di .env dengan kredensial Anda. Gunakan kata sandi minimal 12 karakter. Jalankan php artisan db:seed, lalu kosongkan kembali kedua variabel tersebut. Seeder membuat owner pertama dan tipe pesanan awal.

Aset frontend siap pakai terdapat di public/build. Jika mengubah Blade, CSS, atau JavaScript, jalankan npm ci dan npm run build. Sertakan keluaran build terbaru dan manifest saat commit. Uji dengan composer test.

## Auto-deploy dari GitHub di Hostinger Single

1. Di hPanel buka **Tingkat lanjut → Konfigurasi PHP → Opsi PHP**. Hapus hanya proc_open dari kolom disableFunctions, simpan, lalu jalankan **Penempatan → Deploy ulang**. Composer memakai fungsi ini untuk menjalankan proses instalasi. PHP 8.3 yang sudah terpilih kompatibel dengan proyek. [Pengaturan fungsi PHP Hostinger](https://www.hostinger.com/support/3212034-how-to-enable-disabled-php-functions-in-hostinger/)
2. Hubungkan repo dan gunakan branch main dengan folder public_html. Hostinger memasang Composer saat deploy. Aset frontend sudah tersedia di repo. [Deployment Git Hostinger](https://www.hostinger.com/support/1583302-how-to-deploy-a-git-repository-in-hostinger/)
3. Buat database dan user MySQL melalui **Database** di hPanel. Pakai nama lengkap database dan user sesuai awalan akun yang ditampilkan.
4. Di File Manager, buat folder takato_data sejajar dengan public_html di folder domain. Salin isi public_html/deploy/hostinger/.env.example ke takato_data/.env. Isi APP_URL dengan URL HTTPS domain sementara, konfigurasi DB_*, serta email dan kata sandi owner pertama. Biarkan APP_KEY kosong saat instalasi baru. Saat memindahkan situs yang sudah ada, gunakan APP_KEY asal.
5. Buka **Tingkat lanjut → Cron Jobs**, pilih jenis PHP, dan masukkan path lengkap dari File Manager menuju public_html/deploy/hostinger/setup.php. Jadwalkan setiap lima menit. Setup mengisi APP_KEY sekali, menjalankan migrasi yang tertunda, membuat owner pertama, dan membangun cache aplikasi. Pada jadwal berikutnya, setup melewati konfigurasi yang sudah diproses. [Cron Jobs Hostinger](https://www.hostinger.com/support/1583465-how-to-set-up-a-cron-job-at-hostinger/)
6. Setelah Cron Job berhasil, uji /up, /login, /booking, dan POS pada domain sementara. Kosongkan TAKATO_OWNER_EMAIL dan TAKATO_OWNER_PASSWORD di .env setelah akun pertama berhasil dibuat. Katalog, meja, dan kasir dapat disiapkan dari panel owner.

File lingkungan, sesi, bukti pembayaran, dan gambar produk tersimpan di takato_data sehingga data tersebut berada di luar folder yang diperbarui Git. GitHub tidak memerlukan kata sandi database atau kredensial Midtrans.

Untuk memakai domain sendiri, gunakan **Change domain** di hPanel dan ubah APP_URL di takato_data/.env. Pastikan path Cron Job menunjuk ke folder domain yang aktif. Jika Midtrans digunakan, perbarui URL notifikasi ke https://domain-baru/api/midtrans-webhook. Isi MIDTRANS_CLIENT_KEY dan MIDTRANS_SERVER_KEY sesuai mode. Gunakan MIDTRANS_SIGNATURE_KEY jika akun Midtrans menyediakan kunci tanda tangan terpisah. [Perubahan domain Hostinger](https://www.hostinger.com/support/6807580-connecting-a-different-domain-to-your-existing-website-at-hostinger/) · [Notifikasi Midtrans](https://docs.midtrans.com/docs/https-notification-webhooks)

## Audit dependensi

Jalankan composer audit --locked --no-dev sebelum mengarahkan domain publik ke aplikasi. Sejumlah advisori Laravel 12 masih dilaporkan pada lockfile proyek. Build yang berhasil tidak menutup temuan tersebut.
