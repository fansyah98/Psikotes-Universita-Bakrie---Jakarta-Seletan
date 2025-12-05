<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('global/image/logo.png') }}" type="image/x-icon">
    <title>Sistem Bioskop</title>
<link rel="stylesheet" href="{{ asset('global/css/style.css') }}">
</head>
    <div @class(['container'])>
        <h1>Sistem Informasi Bioskop</h1>
 <div @class(['nav'])>
    <ul>
        <li><a href="/studio">Studio</a></li>
        <li><a href="/flim">Daftar Flim</a></li>
        <li><a href="/booking">Pemesanan</a></li>
        <li><a href="/pemesanan">Riwayat Pemenesan</a></li>
        <li><a href="/jadwal">Jadwal Flim</a></li>
    </ul>
</div>
