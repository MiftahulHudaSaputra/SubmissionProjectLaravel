<h1>Detail Jurusan</h1>
<p>Kode: {{ $jurusan->kode }}</p>
<p>Nama: {{ $jurusan->nama }}</p>
<p>Akreditasi: {{ $jurusan->akreditasi }}</p>
<p>Jenjang: {{ $jurusan->jenjang }}</p>
<p>Keterangan: {{ $jurusan->keterangan }}</p>
<p>Waktu Pembuatan: {{ $jurusan->created_at->format('d-m-Y H:i') }}</p>