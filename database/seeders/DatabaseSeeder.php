<?php
 
namespace Database\Seeders;
 
use App\Models\Package;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\StatusLog;
use App\Models\Tent;
use App\Models\User;
use App\Models\WalkinTransaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
 
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed 5 Akun Demo Multi-Role + 1 Akun Pengunjung Tambahan
        $visitor = User::create([
            'name' => 'Raka Pratama',
            'email' => 'visitor@bhumibambu.com',
            'password' => Hash::make('password'),
            'phone_number' => '081234567890',
            'role' => User::ROLE_VISITOR,
            'email_verified_at' => now(),
        ]);
 
        $visitor2 = User::create([
            'name' => 'Nadia Kusuma',
            'email' => 'nadia@bhumibambu.com',
            'password' => Hash::make('password'),
            'phone_number' => '085611223344',
            'role' => User::ROLE_VISITOR,
            'email_verified_at' => now(),
        ]);
 
        $admin = User::create([
            'name' => 'Dina Marlina (Admin)',
            'email' => 'admin@bhumibambu.com',
            'password' => Hash::make('password'),
            'phone_number' => '081399001122',
            'role' => User::ROLE_ADMIN,
            'email_verified_at' => now(),
        ]);
 
        $kasir = User::create([
            'name' => 'Bagus Santoso (Kasir)',
            'email' => 'kasir@bhumibambu.com',
            'password' => Hash::make('password'),
            'phone_number' => '081399002233',
            'role' => User::ROLE_KASIR,
            'email_verified_at' => now(),
        ]);
 
        User::create([
            'name' => 'Hendra Wijaya (Operasional)',
            'email' => 'operasional@bhumibambu.com',
            'password' => Hash::make('password'),
            'phone_number' => '081399003344',
            'role' => User::ROLE_OPERASIONAL,
            'email_verified_at' => now(),
        ]);
 
        User::create([
            'name' => 'Budi Hartono (Management)',
            'email' => 'management@bhumibambu.com',
            'password' => Hash::make('password'),
            'phone_number' => '081399004455',
            'role' => User::ROLE_MANAGEMENT,
            'email_verified_at' => now(),
        ]);
 
        // 2. Seed HANYA 2 Paket Utama yang Dilayani Bhumi Bambu Baturraden
        $pkgCamping = Package::create([
            'name' => 'Camping Ground',
            'category' => Package::CATEGORY_CAMPING,
            'description' => 'Paket bermalam di lahan tenda hutan bambu lereng Gunung Slamet yang sejuk dan tenang. Tersedia 10 lahan tenda eksklusif lengkap dengan akses curug alami, colokan listrik, kamar mandi air hangat, dan area api unggun.',
            'facilities' => [
                '1 Lahan Tenda Eksklusif (Pilihan T-01 s/d T-10)',
                'Tenda Dome, Matras & Sleeping Bag',
                'Lampu Tenda & Akses Sumber Listrik',
                'Akses Curug Alami & Spot Foto Hutan Bambu',
                'Kamar Mandi Air Hangat & Mushola',
                'Area Api Unggun & Keamanan 24 Jam',
            ],
            'price' => 350000,
            'duration' => 'Per Malam (1–7 Malam)',
            'min_capacity' => 2,
            'max_capacity' => 6,
            'check_in_time' => '14:00 WIB',
            'check_out_time' => '12:00 WIB',
            'image' => '/images/pkg-camping.jpg',
            'is_active' => true,
        ]);
 
        $pkgOutbound = Package::create([
            'name' => 'Outbound & Gathering',
            'category' => Package::CATEGORY_OUTBOUND,
            'description' => 'Pemesanan tiket masuk wisata reguler dalam jumlah banyak untuk rombongan sekolah, instansi, perusahaan, maupun komunitas. Kunjungan harian tanpa menginap (tidak memerlukan tenda) dengan akses lapangan rumput, pendopo bambu, dan curug alami.',
            'facilities' => [
                'Tiket Masuk Wisata Reguler Rombongan (Harian, Tanpa Tenda)',
                'Akses Lapangan Rumput Kegiatan Outbound & Gathering',
                'Penggunaan Pendopo Bambu untuk Briefing & Istirahat',
                'Akses Curug Alami & Jalur Hutan Bambu',
                'Area Parkir Luas untuk Bus & Kendaraan Rombongan',
                'Toilet Bersih & Mushola Kawasan',
            ],
            'price' => 35000,
            'duration' => '1 Hari (08:00 - 16:00)',
            'min_capacity' => 15,
            'max_capacity' => 150,
            'check_in_time' => '08:00 WIB',
            'check_out_time' => '16:00 WIB',
            'image' => '/images/pkg-outbound.jpg',
            'is_active' => true,
        ]);
 
        // 3. Seed TEPAT 10 Lahan Tenda (T-01 s/d T-10)
        $tentsData = [
            ['T-01', 'Lahan Tenda Bambu 1', 4, Tent::STATUS_PENUH, 'Terisi tamu check-in hari ini'],
            ['T-02', 'Lahan Tenda Bambu 2', 4, Tent::STATUS_KOSONG, 'Siap pakai, area bersih'],
            ['T-03', 'Lahan Tenda Bambu 3', 4, Tent::STATUS_KOSONG, 'Siap pakai'],
            ['T-04', 'Lahan Tenda Riverside 1', 6, Tent::STATUS_PENUH, 'Terisi tamu menginap'],
            ['T-05', 'Lahan Tenda Riverside 2', 6, Tent::STATUS_KOSONG, 'Dek kayu siap pakai'],
            ['T-06', 'Lahan Tenda Riverside 3', 6, Tent::STATUS_MAINTENANCE, 'Perbaikan alas dek kayu'],
            ['T-07', 'Lahan Tenda Pinus 1', 6, Tent::STATUS_KOSONG, 'Siap pakai'],
            ['T-08', 'Lahan Tenda Pinus 2', 6, Tent::STATUS_KOSONG, 'Siap pakai'],
            ['T-09', 'Lahan Tenda Lembah 1', 4, Tent::STATUS_KOSONG, 'Dekat jalur curug'],
            ['T-10', 'Lahan Tenda Lembah 2', 4, Tent::STATUS_MAINTENANCE, 'Pembersihan & perawatan rumput'],
        ];
 
        $tents = [];
        foreach ($tentsData as [$number, $name, $cap, $status, $notes]) {
            $tents[$number] = Tent::create([
                'tent_number' => $number,
                'name' => $name,
                'capacity' => $cap,
                'status' => $status,
                'notes' => $notes,
            ]);
        }
 
        // 4. Seed Data Dummy Reservasi untuk Kedua Paket di Berbagai Status
        // (a) Menunggu Verifikasi - Camping Ground 2 Malam DP 50%
        $res1 = Reservation::create([
            'booking_code' => 'BB-2026A101',
            'ticket_code' => null,
            'user_id' => $visitor->id,
            'package_id' => $pkgCamping->id,
            'tent_id' => null,
            'customer_name' => $visitor->name,
            'customer_email' => $visitor->email,
            'customer_phone' => $visitor->phone_number,
            'check_in_date' => now()->addDays(4)->toDateString(),
            'duration_nights' => 2,
            'check_out_date' => now()->addDays(6)->toDateString(),
            'guest_count' => 4,
            'total_price' => 700000,
            'payment_scheme' => Reservation::SCHEME_DP_50,
            'amount_paid' => 0,
            'remaining_balance' => 700000,
            'status' => Reservation::STATUS_MENUNGGU_VERIFIKASI,
            'notes' => 'Mohon lahan tenda dekat sumber listrik (menginap 2 malam).',
        ]);
 
        Payment::create([
            'reservation_id' => $res1->id,
            'payment_type' => Payment::TYPE_DP,
            'payment_method' => Payment::METHOD_QRIS,
            'amount' => 350000,
            'proof_image' => 'proofs/sample-proof.svg',
            'status' => Payment::STATUS_PENDING,
            'paid_at' => now()->subHours(2),
        ]);
 
        // (b) Disetujui - Camping Ground 1 Malam DP 50% (siap Check-in & pelunasan onsite)
        $res2 = Reservation::create([
            'booking_code' => 'BB-2026B202',
            'ticket_code' => 'TKT-BB-2612-K9M2P',
            'user_id' => $visitor->id,
            'package_id' => $pkgCamping->id,
            'tent_id' => null,
            'customer_name' => $visitor->name,
            'customer_email' => $visitor->email,
            'customer_phone' => $visitor->phone_number,
            'check_in_date' => now()->toDateString(),
            'duration_nights' => 1,
            'check_out_date' => now()->addDay()->toDateString(),
            'guest_count' => 5,
            'total_price' => 350000,
            'payment_scheme' => Reservation::SCHEME_DP_50,
            'amount_paid' => 175000,
            'remaining_balance' => 175000,
            'status' => Reservation::STATUS_DISETUJUI,
            'notes' => 'Keluarga dengan 2 anak.',
        ]);
 
        Payment::create([
            'reservation_id' => $res2->id,
            'payment_type' => Payment::TYPE_DP,
            'payment_method' => Payment::METHOD_TRANSFER,
            'amount' => 175000,
            'proof_image' => 'proofs/sample-proof.svg',
            'status' => Payment::STATUS_VERIFIED,
            'verified_by' => $admin->id,
            'paid_at' => now()->subDay(),
        ]);
 
        // (c) Ditolak - Camping Ground (uji ajukan ulang oleh visitor)
        $res3 = Reservation::create([
            'booking_code' => 'BB-2026C303',
            'ticket_code' => null,
            'user_id' => $visitor->id,
            'package_id' => $pkgCamping->id,
            'tent_id' => null,
            'customer_name' => $visitor->name,
            'customer_email' => $visitor->email,
            'customer_phone' => $visitor->phone_number,
            'check_in_date' => now()->addDays(7)->toDateString(),
            'duration_nights' => 1,
            'check_out_date' => now()->addDays(8)->toDateString(),
            'guest_count' => 3,
            'total_price' => 350000,
            'payment_scheme' => Reservation::SCHEME_LUNAS_100,
            'amount_paid' => 0,
            'remaining_balance' => 350000,
            'status' => Reservation::STATUS_DITOLAK,
            'rejection_reason' => 'Nominal pada bukti transfer tidak terbaca jelas (terpotong). Silakan unggah ulang bukti transfer yang utuh.',
        ]);
 
        Payment::create([
            'reservation_id' => $res3->id,
            'payment_type' => Payment::TYPE_PELUNASAN_ONLINE,
            'payment_method' => Payment::METHOD_TRANSFER,
            'amount' => 350000,
            'proof_image' => 'proofs/sample-proof.svg',
            'status' => Payment::STATUS_REJECTED,
            'verified_by' => $admin->id,
            'paid_at' => now()->subDays(2),
        ]);
 
        // (d) Check-In (T-01) - Camping Ground 2 Malam (DP + sudah pelunasan QRIS onsite sebelum check-in)
        $res4 = Reservation::create([
            'booking_code' => 'BB-2026D404',
            'ticket_code' => 'TKT-BB-2612-X4R7Q',
            'user_id' => $visitor2->id,
            'package_id' => $pkgCamping->id,
            'tent_id' => $tents['T-01']->id,
            'customer_name' => 'Nadia Kusuma',
            'customer_email' => 'nadia@bhumibambu.com',
            'customer_phone' => '085611223344',
            'check_in_date' => now()->toDateString(),
            'duration_nights' => 2,
            'check_out_date' => now()->addDays(2)->toDateString(),
            'guest_count' => 3,
            'total_price' => 700000,
            'payment_scheme' => Reservation::SCHEME_DP_50,
            'amount_paid' => 700000,
            'remaining_balance' => 0,
            'status' => Reservation::STATUS_CHECK_IN,
        ]);
 
        Payment::create([
            'reservation_id' => $res4->id,
            'payment_type' => Payment::TYPE_DP,
            'payment_method' => Payment::METHOD_QRIS,
            'amount' => 350000,
            'proof_image' => 'proofs/sample-proof.svg',
            'status' => Payment::STATUS_VERIFIED,
            'verified_by' => $admin->id,
            'paid_at' => now()->subDays(1),
        ]);
 
        Payment::create([
            'reservation_id' => $res4->id,
            'payment_type' => Payment::TYPE_PELUNASAN_ONSITE,
            'payment_method' => Payment::METHOD_QRIS,
            'amount' => 350000,
            'proof_image' => null,
            'status' => Payment::STATUS_VERIFIED,
            'verified_by' => $kasir->id,
            'paid_at' => now()->subHours(2),
        ]);
 
        // (e) Check-In (T-04) - Camping Ground 1 Malam Lunas 100%, siap Check-Out
        $res5 = Reservation::create([
            'booking_code' => 'BB-2026E505',
            'ticket_code' => 'TKT-BB-2612-L8W3N',
            'user_id' => $visitor2->id,
            'package_id' => $pkgCamping->id,
            'tent_id' => $tents['T-04']->id,
            'customer_name' => 'Dimas Saputra',
            'customer_email' => 'nadia@bhumibambu.com',
            'customer_phone' => '085699887766',
            'check_in_date' => now()->subDay()->toDateString(),
            'duration_nights' => 1,
            'check_out_date' => now()->toDateString(),
            'guest_count' => 4,
            'total_price' => 350000,
            'payment_scheme' => Reservation::SCHEME_LUNAS_100,
            'amount_paid' => 350000,
            'remaining_balance' => 0,
            'status' => Reservation::STATUS_CHECK_IN,
        ]);
 
        Payment::create([
            'reservation_id' => $res5->id,
            'payment_type' => Payment::TYPE_PELUNASAN_ONLINE,
            'payment_method' => Payment::METHOD_QRIS,
            'amount' => 350000,
            'proof_image' => 'proofs/sample-proof.svg',
            'status' => Payment::STATUS_VERIFIED,
            'verified_by' => $admin->id,
            'paid_at' => now()->subDays(2),
        ]);
 
        // (f) Outbound & Gathering - Disetujui DP 50% (kunjungan rombongan tanpa tenda)
        $res6 = Reservation::create([
            'booking_code' => 'BB-2026F606',
            'ticket_code' => 'TKT-BB-2612-OB45Z',
            'user_id' => $visitor->id,
            'package_id' => $pkgOutbound->id,
            'tent_id' => null,
            'customer_name' => 'PT Sinar Banyumas Sejahtera (Raka)',
            'customer_email' => $visitor->email,
            'customer_phone' => '081234567890',
            'check_in_date' => now()->addDays(2)->toDateString(),
            'duration_nights' => 1,
            'check_out_date' => now()->addDays(2)->toDateString(),
            'guest_count' => 30,
            'total_price' => 35000 * 30,
            'payment_scheme' => Reservation::SCHEME_DP_50,
            'amount_paid' => (35000 * 30) / 2,
            'remaining_balance' => (35000 * 30) / 2,
            'status' => Reservation::STATUS_DISETUJUI,
            'notes' => 'Rombongan gathering 30 orang, tiba pukul 08.30 WIB (tiket harian tanpa tenda).',
        ]);
 
        Payment::create([
            'reservation_id' => $res6->id,
            'payment_type' => Payment::TYPE_DP,
            'payment_method' => Payment::METHOD_TRANSFER,
            'amount' => 525000,
            'proof_image' => 'proofs/sample-proof.svg',
            'status' => Payment::STATUS_VERIFIED,
            'verified_by' => $admin->id,
            'paid_at' => now()->subHours(6),
        ]);
 
        // (g) Outbound & Gathering - Menunggu Verifikasi (tiket rombongan tanpa tenda)
        $res7 = Reservation::create([
            'booking_code' => 'BB-2026G707',
            'ticket_code' => null,
            'user_id' => $visitor2->id,
            'package_id' => $pkgOutbound->id,
            'tent_id' => null,
            'customer_name' => 'SMA Negeri 2 Purwokerto (Bu Nadia)',
            'customer_email' => $visitor2->email,
            'customer_phone' => '085611223344',
            'check_in_date' => now()->addDays(5)->toDateString(),
            'duration_nights' => 1,
            'check_out_date' => now()->addDays(5)->toDateString(),
            'guest_count' => 40,
            'total_price' => 35000 * 40,
            'payment_scheme' => Reservation::SCHEME_LUNAS_100,
            'amount_paid' => 0,
            'remaining_balance' => 35000 * 40,
            'status' => Reservation::STATUS_MENUNGGU_VERIFIKASI,
            'notes' => 'Kunjungan rombongan siswa 40 peserta (1 hari, tanpa tenda).',
        ]);
 
        Payment::create([
            'reservation_id' => $res7->id,
            'payment_type' => Payment::TYPE_PELUNASAN_ONLINE,
            'payment_method' => Payment::METHOD_TRANSFER,
            'amount' => 1400000,
            'proof_image' => 'proofs/sample-proof.svg',
            'status' => Payment::STATUS_PENDING,
            'paid_at' => now()->subHour(),
        ]);
 
        // (h) Check-Out selesai
        $res8 = Reservation::create([
            'booking_code' => 'BB-2026H808',
            'ticket_code' => 'TKT-BB-2612-FIN99',
            'user_id' => $visitor2->id,
            'package_id' => $pkgCamping->id,
            'tent_id' => null,
            'customer_name' => 'Keluarga Hendrawan',
            'customer_email' => $visitor2->email,
            'customer_phone' => '085700112233',
            'check_in_date' => now()->subDays(3)->toDateString(),
            'duration_nights' => 1,
            'check_out_date' => now()->subDays(2)->toDateString(),
            'guest_count' => 5,
            'total_price' => 350000,
            'payment_scheme' => Reservation::SCHEME_DP_50,
            'amount_paid' => 350000,
            'remaining_balance' => 0,
            'status' => Reservation::STATUS_CHECK_OUT,
        ]);
 
        Payment::create([
            'reservation_id' => $res8->id,
            'payment_type' => Payment::TYPE_DP,
            'payment_method' => Payment::METHOD_QRIS,
            'amount' => 175000,
            'proof_image' => 'proofs/sample-proof.svg',
            'status' => Payment::STATUS_VERIFIED,
            'verified_by' => $admin->id,
            'paid_at' => now()->subDays(4),
        ]);
 
        Payment::create([
            'reservation_id' => $res8->id,
            'payment_type' => Payment::TYPE_PELUNASAN_ONSITE,
            'payment_method' => Payment::METHOD_QRIS,
            'amount' => 175000,
            'proof_image' => null,
            'status' => Payment::STATUS_VERIFIED,
            'verified_by' => $kasir->id,
            'paid_at' => now()->subDays(2),
        ]);
 
        // 5. Seed Contoh Riwayat Status (LogStatus) untuk Reservasi
        StatusLog::record($res1, null, Reservation::STATUS_MENUNGGU_VERIFIKASI, $visitor->id, 'Pengajuan reservasi baru dengan DP 50%');
 
        StatusLog::record($res2, null, Reservation::STATUS_MENUNGGU_VERIFIKASI, $visitor->id, 'Pengajuan reservasi baru dengan DP 50%');
        StatusLog::record($res2, Reservation::STATUS_MENUNGGU_VERIFIKASI, Reservation::STATUS_DISETUJUI, $admin->id, 'Pembayaran DP disetujui dan kode tiket diterbitkan');
 
        StatusLog::record($res3, null, Reservation::STATUS_MENUNGGU_VERIFIKASI, $visitor->id, 'Pengajuan reservasi baru');
        StatusLog::record($res3, Reservation::STATUS_MENUNGGU_VERIFIKASI, Reservation::STATUS_DITOLAK, $admin->id, 'Bukti transfer terpotong dan perlu diunggah ulang');
 
        StatusLog::record($res4, null, Reservation::STATUS_MENUNGGU_VERIFIKASI, $visitor2->id, 'Pengajuan reservasi baru');
        StatusLog::record($res4, Reservation::STATUS_MENUNGGU_VERIFIKASI, Reservation::STATUS_DISETUJUI, $admin->id, 'Pembayaran DP disetujui');
        StatusLog::record($res4, Reservation::STATUS_DISETUJUI, 'lunas', $kasir->id, 'Pelunasan sisa tagihan onsite via QRIS');
        StatusLog::record($res4, Reservation::STATUS_DISETUJUI, Reservation::STATUS_CHECK_IN, $kasir->id, 'Tamu check-in di Lahan Tenda T-01');
 
        // 6. Seed Transaksi Kasir Walk-In (Hanya Tiket Reguler Rp 15.000 - akses semua wisata)
        WalkinTransaction::create([
            'transaction_code' => 'WI-' . now()->format('Ymd') . '-001A',
            'cashier_id' => $kasir->id,
            'ticket_type' => WalkinTransaction::DEFAULT_TICKET_TYPE,
            'quantity' => 4,
            'unit_price' => WalkinTransaction::DEFAULT_UNIT_PRICE,
            'total_amount' => 4 * WalkinTransaction::DEFAULT_UNIT_PRICE,
            'payment_method' => 'qris',
            'created_at' => now()->subHours(3),
            'updated_at' => now()->subHours(3),
        ]);
 
        WalkinTransaction::create([
            'transaction_code' => 'WI-' . now()->format('Ymd') . '-002B',
            'cashier_id' => $kasir->id,
            'ticket_type' => WalkinTransaction::DEFAULT_TICKET_TYPE,
            'quantity' => 2,
            'unit_price' => WalkinTransaction::DEFAULT_UNIT_PRICE,
            'total_amount' => 2 * WalkinTransaction::DEFAULT_UNIT_PRICE,
            'payment_method' => 'qris',
            'created_at' => now()->subHour(),
            'updated_at' => now()->subHour(),
        ]);
 
        WalkinTransaction::create([
            'transaction_code' => 'WI-' . now()->subDay()->format('Ymd') . '-003C',
            'cashier_id' => $kasir->id,
            'ticket_type' => WalkinTransaction::DEFAULT_TICKET_TYPE,
            'quantity' => 6,
            'unit_price' => WalkinTransaction::DEFAULT_UNIT_PRICE,
            'total_amount' => 6 * WalkinTransaction::DEFAULT_UNIT_PRICE,
            'payment_method' => 'qris',
            'created_at' => now()->subDay(),
            'updated_at' => now()->subDay(),
        ]);
    }
}