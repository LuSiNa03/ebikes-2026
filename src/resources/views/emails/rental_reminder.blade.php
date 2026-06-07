<!DOCTYPE html>
<html>
<head>
    <title>Peringatan Waktu Sewa</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f3f4f6; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px;">
        <h2 style="color: #ea580c;">Halo {{ $rental->user->name }},</h2>
        <p>Waktu penyewaan sepeda listrik <strong>{{ $rental->bike->name }}</strong> Anda hampir habis!</p>
        
        <div style="background-color: #fff7ed; padding: 15px; border-radius: 8px; margin: 20px 0;">
            <p><strong>Sisa Waktu:</strong> Kurang dari 10 Menit</p>
            <p><strong>Waktu Berakhir:</strong> {{ $rental->end_time->format('d M Y H:i') }}</p>
            <p><strong>Total Biaya:</strong> Rp {{ number_format($rental->total_price, 0, ',', '.') }}</p>
        </div>

        <p>Harap segera mengembalikan sepeda atau memperpanjang waktu sewa Anda melalui dashboard aplikasi.</p>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="{{ url('/user/dashboard') }}" style="background-color: #ea580c; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Buka Dashboard</a>
        </div>
    </div>
</body>
</html>
