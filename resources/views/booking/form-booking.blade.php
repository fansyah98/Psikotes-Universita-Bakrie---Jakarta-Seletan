@include('layouts.header')

<div class="form-card">
    <form action="{{ route('booking.store') }}" method="POST">
        @csrf

        {{-- Nama Pemesan --}}
        <label>Kode Booking</label>
        <input type="text" name="booking_code" value="{{ $kodeBooking }}" readonly>
        @error('nama')
            <small>{{ $message }}</small>
        @enderror

        {{-- Nama Pemesan --}}
        <label>Nama Pemesan</label>
        <input type="text" name="nama_pemesan" placeholder="Masukkan nama Anda">
        @error('nama')
            <small>{{ $message }}</small>
        @enderror

  
    <label>Jadwal Film</label>
<select name="id_jadwal">
    <option value="">-- Pilih Jadwal --</option>
    @foreach ($jadwal as $j)
        <option value="{{ $j->id }}">
            {{ $j->flim->judul }} | {{ $j->tanggal_tayang }} - {{ $j->waktu_tayang }}
        </option>
    @endforeach
</select>
@error('id_jadwal')
    <small style="color:red;">{{ $message }}</small>
@enderror



      <label>Pilih Kursi</label>
<select name="id_kursi">
    <option value="">-- Pilih Kursi --</option>
    @foreach ($kursi as $k)
        <option value="{{ $k->id }}">
            {{ $k->nomor_kursi }} (Studio: {{ $k->studio->nama_studio }})
        </option>
    @endforeach
</select>
@error('id_kursi')
<small>{{ $message }}</small>
@enderror



        <br><br><br>

        <button class="btn-submit" type="submit">Pesan Sekarang</button>
    </form>
</div>

@include('layouts.footer')
