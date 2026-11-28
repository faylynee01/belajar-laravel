<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kampus & Pusat Informasi</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f6f9; margin: 0; padding: 40px; color: #333; }
        .container { max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        h1 { color: #2c3e50; border-bottom: 3px solid #2980b9; padding-bottom: 12px; margin-top: 0; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 25px; }
        .card { background: #f8f9fa; border-left: 4px solid #2980b9; padding: 18px; border-radius: 6px; }
        .card h3 { margin-top: 0; color: #2c3e50; }
        .card p { margin: 6px 0; line-height: 1.6; color: #555; }
        .btn-back { display: inline-block; margin-top: 25px; background: #34495e; color: white; padding: 10px 18px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-back:hover { background: #2c3e50; }
        @media (max-width: 600px) {
            .info-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Pusat Kontak & Layanan Informasi Kampus</h1>
        <p>Silakan hubungi bagian administrasi, akademik, atau perpustakaan melalui kontak resmi berikut:</p>

        <div class="info-grid">
            <div class="card">
                <h3>Alamat Kampus Utama</h3>
                <p>Jl. Surya Kencana No. 1, Pamulang Barat, Kec. Pamulang, Kota Tangerang Selatan, Banten 15417</p>
            </div>
            <div class="card">
                <h3>Kontak & Email Resmi</h3>
                <p><b>Telepon:</b> (021) 7412566</p>
                <p><b>WhatsApp:</b> +62 812-3456-7890</p>
                <p><b>Email:</b> info@kampus.ac.id / sekretariat@kampus.ac.id</p>
            </div>
            <div class="card">
                <h3>Jam Operasional Pelayanan</h3>
                <p><b>Senin - Jumat:</b> 08.00 - 16.00 WIB</p>
                <p><b>Sabtu:</b> 08.00 - 13.00 WIB</p>
                <p><b>Minggu & Libur:</b> Tutup</p>
            </div>
            <div class="card">
                <h3>Bantuan Teknis Portal</h3>
                <p>Layanan bantuan akun portal akademik dan sistem e-perpustakaan kampus.</p>
                <p><b>Helpdesk IT:</b> support@kampus.ac.id</p>
            </div>
        </div>

        <a href="{{ url('/') }}" class="btn-back">&larr; Kembali ke Beranda</a>
    </div>
</body>
</html>
