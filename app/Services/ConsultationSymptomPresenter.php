<?php

namespace App\Services;

final class ConsultationSymptomPresenter
{
    /** @var array<string, string> */
    private const LABELS = [
        'G01' => 'Komputer menyala, tetapi monitor tidak menampilkan gambar.',
        'G02' => 'Ada garis mendatar atau tegak pada layar monitor.',
        'G03' => 'Tampilan awal komputer sebelum Windows tidak muncul.',
        'G04' => 'Muncul pesan kesalahan saat komputer baru dinyalakan.',
        'G05' => 'Komputer mengeluarkan bunyi beep saat dinyalakan.',
        'G06' => 'Hard disk mengeluarkan suara tidak biasa, seperti berdecit atau berbunyi klik.',
        'G07' => 'Komputer sering macet atau aplikasi tiba-tiba tertutup saat digunakan.',
        'G08' => 'Komputer berulang kali memeriksa disk setiap kali dinyalakan.',
        'G09' => 'Muncul pesan kesalahan saat menjalankan aplikasi gambar atau video.',
        'G10' => 'Komponen atau perangkat yang terpasang tidak muncul di daftar perangkat Windows.',
        'G11' => 'Komputer tiba-tiba memulai ulang sendiri.',
        'G12' => 'Layar Windows menampilkan layar biru dengan pesan kesalahan.',
        'G13' => 'Muncul pesan kesalahan saat Windows mulai dijalankan dari penyimpanan.',
        'G14' => 'Komputer tidak menunjukkan tanda menyala sama sekali.',
        'G15' => 'Komputer sering mati sendiri secara tiba-tiba.',
        'G16' => 'Windows menampilkan pesan bahwa memori tidak cukup.',
        'G17' => 'Komputer terasa lambat saat membuka atau memakai aplikasi.',
        'G18' => 'Tampilan gambar atau video bergerak sangat lambat.',
        'G19' => 'Perangkat yang terpasang tidak terdeteksi saat komputer dinyalakan.',
        'G20' => 'Informasi perangkat yang ditampilkan saat komputer dinyalakan tidak sesuai.',
        'G21' => 'Hanya sebagian perangkat komputer yang berfungsi.',
        'G22' => 'Sebagian atau semua tombol keyboard tidak merespons.',
        'G23' => 'Kursor di layar tidak bergerak saat mouse digerakkan.',
        'G24' => 'Gambar di monitor tampak pecah, berbercak hitam, atau bentuknya berubah.',
        'G25' => 'Terdengar satu bunyi beep panjang saat komputer dinyalakan.',
        'G26' => 'Lampu indikator komputer tidak menyala saat tombol daya ditekan.',
        'G27' => 'Komputer mati total dan tidak merespons tombol daya.',
        'G28' => 'Terdengar bunyi beep berulang kali saat komputer dinyalakan.',
        'G29' => 'Komputer memulai ulang sebelum layar Windows muncul.',
        'G30' => 'Komputer lambat merespons saat Anda mengetik atau mengeklik.',
        'G31' => 'Lampu indikator monitor berwarna merah atau oranye.',
        'G32' => 'Mouse kadang melakukan klik dua kali meski tombol ditekan sekali.',
        'G33' => 'Lampu pada mouse tidak menyala saat mouse disambungkan.',
    ];

    public function label(string $code, string $fallback): string
    {
        return self::LABELS[$code] ?? $fallback;
    }
}
