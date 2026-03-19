<h2>Tambah Event</h2>

<form method="POST" action="/event/simpan">
    @csrf
    <input type="text" name="nama_event"><br><br>
    <input type="date" name="tanggal"><br><br>
    <button>Simpan</button>
</form>