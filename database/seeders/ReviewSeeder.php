<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $reviewsBySlug = [
            'candi-borobudur' => [
                ['reviewer_name' => 'Rizky Pratama', 'rating' => 5, 'experience_type' => 'vr_tour', 'comment' => 'Tur VR 360° sangat membantu melihat posisi stupa dan sunrise spot sebelum pesan tiket naik struktur candi. E-Ticket QR langsung lolos di pintu masuk!'],
                ['reviewer_name' => 'Dewi Lestari', 'rating' => 4, 'experience_type' => 'kunjungan', 'comment' => 'Pemandangan pagi hari luar biasa megah. Pemesanan tiket lewat portal cepat, hanya area parkir cukup padat saat akhir pekan.'],
                ['reviewer_name' => 'Budi Santoso', 'rating' => 3, 'experience_type' => 'ar_preview', 'comment' => 'Model AR 3D candinya keren untuk edukasi anak, tapi saat berkunjung langsung cuaca sempat mendung sehingga sunrise tidak terlihat penuh.'],
                ['reviewer_name' => 'Hendra Wijaya', 'rating' => 2, 'experience_type' => 'kunjungan', 'comment' => 'Kuota naik candi cepat habis kalau pesan mendadak, dan jadwal sesi terasa agak singkat saat ramai rombongan.'],
                ['reviewer_name' => 'Siti Aminah', 'rating' => 1, 'experience_type' => 'kunjungan', 'comment' => 'Datang terlambat dari jam sesi tiket karena macet di jalan raya Magelang, sehingga tidak bisa masuk ke zona utama candi.'],
            ],
            'gunung-bromo' => [
                ['reviewer_name' => 'Andi Nugroho', 'rating' => 5, 'experience_type' => 'vr_tour', 'comment' => 'Cek kondisi kawah dan Penanjakan lewat VR dulu sebelum berangkat ke Probolinggo. Pas tiba di lokasi pemandangannya persis seperti ekspektasi!'],
                ['reviewer_name' => 'Nadia Kusuma', 'rating' => 4, 'experience_type' => 'kunjungan', 'comment' => 'Golden sunrise Bromo tidak pernah mengecewakan. Pakai E-Ticket QR sangat praktis di pos masuk TNBTS.'],
                ['reviewer_name' => 'Fajar Ramadhan', 'rating' => 3, 'experience_type' => 'kunjungan', 'comment' => 'Pemandangan bagus sekali, namun debu vulkanik di lautan pasir cukup tebal dan sewa jip di lokasi harganya naik saat liburan.'],
                ['reviewer_name' => 'Yudi Hartono', 'rating' => 2, 'experience_type' => 'kunjungan', 'comment' => 'Suhu subuh sangat dingin dan kabut tebal menutup matahari terbit di hari kunjungan kami.'],
                ['reviewer_name' => 'Rudi Hermawan', 'rating' => 1, 'experience_type' => 'kunjungan', 'comment' => 'Kemacetan jip menuju Penanjakan parah saat libur panjang sehingga terlambat melihat sunrise.'],
            ],
            'taman-nasional-komodo' => [
                ['reviewer_name' => 'Clara Gunawan', 'rating' => 5, 'experience_type' => 'kunjungan', 'comment' => 'Pulau Padar dan Pink Beach benar-benar memukau! Bisa melihat komodo langsung dengan pendamping ranger resmi.'],
                ['reviewer_name' => 'Dimas Saputra', 'rating' => 4, 'experience_type' => 'ar_preview', 'comment' => 'Preview AR 3D sangat seru dicoba bareng keluarga sebelum terbang ke Labuan Bajo. Fasilitas dermaga juga sudah rapi.'],
                ['reviewer_name' => 'Tania Melati', 'rating' => 3, 'experience_type' => 'kunjungan', 'comment' => 'Alamnya indah, tetapi biaya sewa kapal dan retribusi total untuk rombongan kecil terasa cukup mahal.'],
                ['reviewer_name' => 'Bambang Suryadi', 'rating' => 2, 'experience_type' => 'kunjungan', 'comment' => 'Cuaca sangat terik saat mendaki Pulau Padar dan tempat berteduh di jalur trekking masih minim.'],
                ['reviewer_name' => 'Agus Setiawan', 'rating' => 1, 'experience_type' => 'kunjungan', 'comment' => 'Gelombang laut sedang tinggi saat musim angin timur sehingga beberapa spot snorkeling dibatalkan demi keselamatan.'],
            ],
            'kepulauan-raja-ampat' => [
                ['reviewer_name' => 'Maya Putri', 'rating' => 5, 'experience_type' => 'vr_tour', 'comment' => 'Sebelum menabung untuk ke Piaynemo, tur VR 360° ini bikin makin semangat! Realitanya di Papua Barat jauh lebih jernih dan tenang.'],
                ['reviewer_name' => 'Kevin Tanoto', 'rating' => 4, 'experience_type' => 'kunjungan', 'comment' => 'Surga bawah laut terbaik di Indonesia. Terumbu karang masih sangat terjaga dan penduduknya ramah.'],
                ['reviewer_name' => 'Rina Kartika', 'rating' => 3, 'experience_type' => 'kunjungan', 'comment' => 'Destinasinya kelas dunia, hanya akses transportasi antar pulau butuh waktu lama dan sinyal internet terbatas.'],
                ['reviewer_name' => 'Ferry Gunadi', 'rating' => 2, 'experience_type' => 'kunjungan', 'comment' => 'Biaya logistik dan bahan bakar speedboat antar pulau cukup menguras anggaran liburan.'],
                ['reviewer_name' => 'Lukman Hakim', 'rating' => 1, 'experience_type' => 'kunjungan', 'comment' => 'Penerbangan ke Sorong sempat tertunda akibat cuaca buruk sehingga jadwal island hopping berantakan.'],
            ],
            'danau-toba-samosir' => [
                ['reviewer_name' => 'Bonar Siregar', 'rating' => 5, 'experience_type' => 'kunjungan', 'comment' => 'Udara sejuk di Samosir dan budaya Batak di Desa Tomok sangat berkesan. Cocok untuk liburan keluarga.'],
                ['reviewer_name' => 'Lina Marlina', 'rating' => 4, 'experience_type' => 'vr_tour', 'comment' => 'Tur VR-nya membantu memilih penginapan di tepi danau yang pemandangannya paling terbuka.'],
                ['reviewer_name' => 'Surya Darma', 'rating' => 3, 'experience_type' => 'ar_preview', 'comment' => 'Pemandangan danau indah, namun beberapa fasilitas umum di sekitar pelabuhan perlu perawatan lebih rutin.'],
                ['reviewer_name' => 'Robby Hutapea', 'rating' => 2, 'experience_type' => 'kunjungan', 'comment' => 'Beberapa titik dermaga penyeberangan masih perlu perbaikan jadwal kapal agar tidak menunggu terlalu lama.'],
                ['reviewer_name' => 'Murni Simanjuntak', 'rating' => 1, 'experience_type' => 'kunjungan', 'comment' => 'Hujan deras sepanjang hari membuat akses jalan menuju bukit pandang licin dan berkabut tebal.'],
            ],
            'kawah-ijen' => [
                ['reviewer_name' => 'Bagus Wicaksono', 'rating' => 5, 'experience_type' => 'kunjungan', 'comment' => 'Blue fire Kawah Ijen luar biasa langka! Masker gas dan senter wajib dibawa dari bawah.'],
                ['reviewer_name' => 'Putri Ayu', 'rating' => 4, 'experience_type' => 'vr_tour', 'comment' => 'Info jalur pendakian di hotspot VR cukup akurat untuk memperkirakan kesiapan fisik sebelum mendaki dini hari.'],
                ['reviewer_name' => 'Doni Kusuma', 'rating' => 3, 'experience_type' => 'kunjungan', 'comment' => 'Trekking cukup menanjak dan ramai di beberapa tikungan sempit saat jam berangkat pendakian.'],
                ['reviewer_name' => 'Eko Prasetyo', 'rating' => 2, 'experience_type' => 'kunjungan', 'comment' => 'Asap belerang cukup menyengat saat arah angin berubah dan jalur turun lumayan licin.'],
                ['reviewer_name' => 'Nanda Pratama', 'rating' => 1, 'experience_type' => 'kunjungan', 'comment' => 'Kawah sempat ditutup sementara untuk wisatawan karena aktivitas gas belerang meningkat di pagi hari.'],
            ],
            'candi-prambanan' => [
                ['reviewer_name' => 'Anisa Rahma', 'rating' => 5, 'experience_type' => 'ar_preview', 'comment' => 'Miniatur AR 3D Candi Siwa detail banget! Anak-anak langsung hafal nama candi sebelum diajak ke Sleman.'],
                ['reviewer_name' => 'Galih Permana', 'rating' => 4, 'experience_type' => 'kunjungan', 'comment' => 'Kompleks candi bersih, luas, dan sore hari sangat indah untuk foto siluet.'],
                ['reviewer_name' => 'Wahyu Hidayat', 'rating' => 3, 'experience_type' => 'kunjungan', 'comment' => 'Area sangat panas di siang hari karena minim tempat berteduh di zona utama pelataran candi.'],
                ['reviewer_name' => 'Ratna Dewi', 'rating' => 2, 'experience_type' => 'kunjungan', 'comment' => 'Beberapa sudut candi masih diberi pembatas pemugaran sehingga tidak bisa didekati untuk foto.'],
                ['reviewer_name' => 'Joko Susilo', 'rating' => 1, 'experience_type' => 'kunjungan', 'comment' => 'Antrean shuttle di dalam kawasan cukup lama saat rombongan sekolah membludak.'],
            ],
            'museum-nasional-indonesia' => [
                ['reviewer_name' => 'Sari Indah', 'rating' => 5, 'experience_type' => 'ar_preview', 'comment' => 'Kombinasi museum fisik dan fitur WebAR membuat koleksi arca dan sejarah Nusantara terasa hidup.'],
                ['reviewer_name' => 'Ilham Fauzi', 'rating' => 4, 'experience_type' => 'kunjungan', 'comment' => 'Ruangan ber-AC nyaman, tiket sangat terjangkau, cocok untuk wisata edukasi akhir pekan.'],
                ['reviewer_name' => 'Novi Andriani', 'rating' => 3, 'experience_type' => 'kunjungan', 'comment' => 'Beberapa galeri sedang dalam tahap penataan ulang sehingga akses ke lantai tertentu dibatasi.'],
                ['reviewer_name' => 'Rama Aditya', 'rating' => 2, 'experience_type' => 'kunjungan', 'comment' => 'Penanda arah antar gedung lama dan gedung baru kurang jelas bagi pengunjung pertama kali.'],
                ['reviewer_name' => 'Lia Oktavia', 'rating' => 1, 'experience_type' => 'kunjungan', 'comment' => 'Area parkir kendaraan roda empat penuh saat ada acara pameran besar sehingga harus parkir jauh.'],
            ],
            'museum-ullen-sentalu' => [
                ['reviewer_name' => 'Kartika Sari', 'rating' => 5, 'experience_type' => 'kunjungan', 'comment' => 'Pemandu museum sangat informatif menceritakan sejarah Kerajaan Mataram. Suasana hutan Kaliurang juga sejuk.'],
                ['reviewer_name' => 'Reza Mahendra', 'rating' => 4, 'experience_type' => 'vr_tour', 'comment' => 'VR 360° memberi gambaran awal arsitektur unik museum ini sebelum berkunjung ke Yogyakarta.'],
                ['reviewer_name' => 'Wulan Dari', 'rating' => 3, 'experience_type' => 'kunjungan', 'comment' => 'Durasi tur terpandu terasa agak cepat karena banyak rombongan menunggu di belakang.'],
                ['reviewer_name' => 'Taufik Hidayat', 'rating' => 2, 'experience_type' => 'kunjungan', 'comment' => 'Larangan memotret di sebagian besar ruangan dalam cukup ketat, jadi tidak bisa banyak dokumentasi pribadi.'],
                ['reviewer_name' => 'Bayu Segara', 'rating' => 1, 'experience_type' => 'kunjungan', 'comment' => 'Tiba saat hujan deras dan kabut tebal di Kaliurang, sehingga bagian tur taman luar tidak bisa dinikmati.'],
            ],
            'desa-wisata-penglipuran' => [
                ['reviewer_name' => 'Made Surya', 'rating' => 5, 'experience_type' => 'kunjungan', 'comment' => 'Desa terbersih dengan tata ruang tradisional Bali yang sangat rapi dan ramah wisatawan.'],
                ['reviewer_name' => 'Jessica Halim', 'rating' => 4, 'experience_type' => 'ar_preview', 'comment' => 'Brosur XR di portal memudahkan kami melihat peta hutan bambu dan spot foto terbaik.'],
                ['reviewer_name' => 'Dedi Kurniawan', 'rating' => 3, 'experience_type' => 'kunjungan', 'comment' => 'Saat jam siang sangat ramai bus wisata sehingga agak sulit mengambil foto jalanan desa yang sepi.'],
                ['reviewer_name' => 'Iwan Setiadi', 'rating' => 2, 'experience_type' => 'kunjungan', 'comment' => 'Suasana terasa terlalu komersial di beberapa rumah warga yang fokus berjualan suvenir.'],
                ['reviewer_name' => 'Siska Anggraini', 'rating' => 1, 'experience_type' => 'kunjungan', 'comment' => 'Akses keluar area parkir macet cukup panjang saat jam kepulangan rombongan tur.'],
            ],
            'kampung-adat-wae-rebo' => [
                ['reviewer_name' => 'Vina Oktaviani', 'rating' => 5, 'experience_type' => 'kunjungan', 'comment' => 'Trekking 3 jam terbayar lunas begitu melihat 7 rumah adat Mbaru Niang di tengah kabut pegunungan Flores!'],
                ['reviewer_name' => 'Arif Budiman', 'rating' => 4, 'experience_type' => 'vr_tour', 'comment' => 'Tur VR 360° membantu saya mempersiapkan mental dan fisik sebelum mendaki ke kampung adat.'],
                ['reviewer_name' => 'Fikri Ramadhan', 'rating' => 3, 'experience_type' => 'kunjungan', 'comment' => 'Pengalaman budaya autentik, namun fasilitas MCK dan listrik di desa masih sangat terbatas.'],
                ['reviewer_name' => 'Gita Permata', 'rating' => 2, 'experience_type' => 'kunjungan', 'comment' => 'Suhu malam di dalam rumah adat sangat dingin dan tempat tidur komunal cukup padat saat musim ramai.'],
                ['reviewer_name' => 'Heri Susanto', 'rating' => 1, 'experience_type' => 'kunjungan', 'comment' => 'Hujan deras selama perjalanan membuat jalur tanah sangat licin dan berkabut, kurang cocok untuk pemula tanpa pemandu.'],
            ],
            'resor-the-nusa-dua' => [
                ['reviewer_name' => 'Amanda Wijaya', 'rating' => 5, 'experience_type' => 'vr_tour', 'comment' => 'Bisa inspeksi area pantai dan taman resor lewat VR sebelum reservasi. Pelayanannya bintang lima!'],
                ['reviewer_name' => 'Daniel Prasetyo', 'rating' => 4, 'experience_type' => 'kunjungan', 'comment' => 'Pantai tenang, jalur jogging pagi sangat rapi, dan akses masuk kawasan terjaga keamanannya.'],
                ['reviewer_name' => 'Riska Febrianti', 'rating' => 3, 'experience_type' => 'kunjungan', 'comment' => 'Kawasan sangat nyaman, hanya harga makanan dan minuman di sekitar resor tergolong tinggi.'],
                ['reviewer_name' => 'Tommy Wijanarko', 'rating' => 2, 'experience_type' => 'kunjungan', 'comment' => 'Beberapa fasilitas pantai privat hanya bisa diakses tamu hotel tertentu di dalam kawasan.'],
                ['reviewer_name' => 'Nita Sari', 'rating' => 1, 'experience_type' => 'kunjungan', 'comment' => 'Terjadi antrean pemeriksaan kendaraan cukup lama di gerbang utama saat ada event konferensi internasional.'],
            ],
        ];

        foreach ($reviewsBySlug as $slug => $items) {
            $destination = Destination::where('slug', $slug)->first();
            if (! $destination) {
                continue;
            }

            foreach ($items as $item) {
                Review::firstOrCreate(
                    [
                        'destination_id' => $destination->id,
                        'reviewer_name' => $item['reviewer_name'],
                        'rating' => $item['rating'],
                    ],
                    [
                        'experience_type' => $item['experience_type'],
                        'comment' => $item['comment'],
                    ]
                );
            }

            $avg = round((float) $destination->reviews()->avg('rating'), 1);
            if ($avg > 0) {
                $destination->update(['rating' => $avg]);
            }
        }
    }
}
