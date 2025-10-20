<!DOCTYPE html>
<html>
    <head>
        <title>Status Pesanan Berubah</title>
    </head>
    <body>
        <h1>Halo, {{ $customer_name }}</h1>
        <p>
            Pesanan Anda dengan ID
            <strong>{{ $order_id }}</strong>
            sekarang berstatus:
            <strong>{{ $status }}</strong>
            .
        </p>
        <p>Terima kasih telah berbelanja di toko kami. Jika ada pertanyaan, jangan ragu untuk menghubungi kami.</p>
        <p>
            Salam,
            <br />
            {{ config("app.name") }}
        </p>
    </body>
</html>
