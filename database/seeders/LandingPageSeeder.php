<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\About;
use App\Models\faq;
use App\Models\memesan;
use App\Models\Rute;
use Illuminate\Database\Seeder;

class LandingPageSeeder extends Seeder
{
    public function run(): void
    {
        // FAQ
        faq::insert([
            [
                'pertanyaan' => 'Apa saja rute perjalanan yang dilayani oleh Banyu Bancar?',
                'jawaban' => 'Kami melayani rute perjalanan Malang – Gresik – Lamongan – Tuban (PP) dengan layanan antar jemput langsung sesuai alamat.',
            ],
            [
                'pertanyaan' => 'Jenis kendaraan apa yang digunakan untuk perjalanan?',
                'jawaban' => '>Kami menggunakan armada yang nyaman dan berkualitas, yaitu Toyota Hiace dan Innova  Reborn, yang selalu dalam kondisi prima untuk memastikan perjalanan yang aman dan menyenangkan',
            ],
            [
                'pertanyaan' => 'Bagaimana cara melakukan pemesanan tiket?',
                'jawaban' => 'Anda dapat memesan tiket melalui website kami atau langsung menghubungi layanan pelanggan. Cukup isi formulir pemesanan, unggah bukti transfer, dan konfirmasi pemesanan. Setelah pembayaran diverifikasi, tiket dapat dicetak.',
            ],
            [
                'pertanyaan' => 'Apakah ada batasan jumlah bagasi yang diperbolehkan?',
                'jawaban' => 'Setiap penumpang diperbolehkan membawa bagasi dengan ukuran dan berat yang wajar. Jika melebihi batas wajar, akan dikenakan biaya tambahan. Untuk informasi lebih lanjut mengenai batasan bagasi dan biaya tambahan, silakan menghubungi pihak travel.',
            ],
            [
                'pertanyaan' => 'Apakah tersedia layanan perjalanan di luar rute utama?',
                'jawaban' => 'Saat ini, kami hanya melayani rute utama Malang – Gresik – Lamongan – Tuban (PP). Namun, untuk kebutuhan perjalanan khusus atau charter, Anda dapat menghubungi pihak travel untuk informasi lebih lanjut mengenai ketersediaan dan tarif layanan tambahan',
            ],
        ]);

        // About
        About::create([
            'description' => 'Banyu Bancar, di bawah naungan PT Banyu Bancar Nusantara, telah menjadi pilihan utama dalamlayanan travel dan transportasi sejak 2014. Dengan pengalaman lebih dari satu dekade, kami berkomitmen memberikan layanan antar jemput langsung sesuai alamat yang nyaman, efisien, dan tepat waktu. Kami melayani rute <strong>Malang – Gresik – Lamongan –Tuban (PP)</strong> dengan armada Toyota Hiace dan Innova Reborn yang selalu prima, didukung sopir berpengalaman untuk memastikan perjalanan yang aman dan menyenangkan..',
            'image' => 'assets/img/logo3.png', 
        ]);

        // Memesan
        memesan::insert([
            [
                'judul' => '1.Temukan Perjalanan yang Sesuai',
                'icon' => 'bi bi-search icon',
                'isi' => 'Telusuri jadwal perjalanan yang tersedia melalui menu “Jadwal Perjalanan”. Pastikan tanggal dan rute yang sesuai kebutuhan Anda tersedia.',
            ],
            [
                'judul' => '2. Isi Formulir Pemesanan dengan Data yang Benar',
                'icon' => 'bi bi-pencil-square icon',
                'isi' => 'Lengkapi formulir pemesanan dengan data yang akuratdan pastikan semua informasi yang diinput sudah benar sebelum melanjutkan.',
            ],
            [
                'judul' => '3. Lakukan Pembayaran dan Konfirmasi',
                'icon' => 'bi bi-upload icon',
                'isi' => 'Setelah memilih perjalanan, lakukan pembayaran. Unggah bukti transfer sebagai konfirmasi agar proses verifikasi berjalan lebih cepat.',
            ],
            [
                'judul' => '4. Cetak Tiket dan Bersiap untuk Berangkat',
                'icon' => 'bi bi-printer icon',
                'isi' => 'Setelah pembayaran diverifikasi, tiket akan tersedia dan siap untuk dicetak dan pastikan Anda membawa tiket pada hari keberangkatan.',
            ],
        ]);

        // Jadwal
        Rute::insert([
            [
                'keberangkatan' => 'Malang',
                'tujuan' => 'Tuban',
                'waktu' => '08:00',
                'deskripsi' => 'Malang yaitu Rampal, Sulfat, Sawojajar, Suhat, Pakis, Wendit, Arjosari',
                'harga' => 50000,
            ],
            [
                'keberangkatan' => 'Malang',
                'tujuan' => 'Gresik',
                'waktu' => '10:00',
                'deskripsi' => 'Malang yaitu Rampal, Sulfat, Sawojajar, Suhat, Pakis, Wendit, Arjosari',
                'harga' => 50000,
            ],
            [
                'keberangkatan' => 'Malang',
                'tujuan' => 'Lamongan',
                'waktu' => '09:00',
                'deskripsi' => 'Malang yaitu Rampal, Sulfat, Sawojajar, Suhat, Pakis, Wendit, Arjosari',
                'harga' => 50000,
            ],
           
        ]);
    }
}
