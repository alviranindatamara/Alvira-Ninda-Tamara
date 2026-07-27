<!DOCTYPE html>
<html>
<head>
    <title>Penjualan</title>
</head>
<body>

    <h1>Form Penjualan</h1>

    <form action="/penjualan/store" method="POST">
        @csrf

        <input type="number" name="total_pembayaran" placeholder="Total Pembayaran">

        <br><br>

        <select name="metode_pembayaran">
            <option value="cash">Cash</option>
            <option value="transfer">Transfer</option>
        </select>

        <br><br>

        <button type="submit">Simpan</button>
    </form>

</body>
</html>
