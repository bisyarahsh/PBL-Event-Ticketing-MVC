<h2>Beli Ticket</h2>

<form method="POST" action="/ticket/simpan">
    @csrf
    <input type="text" name="nama"><br><br>
    <input type="number" name="jumlah"><br><br>
    <button>Beli</button>
</form>