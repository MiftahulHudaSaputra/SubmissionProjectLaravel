<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jurusan</title>
</head>
<body>
    <h1>Data Jurusan</h1>

    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <a href="{{ route('jurusan.create') }}">Tambah Jurusan</a>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Jurusan</th>
                <th>Akreditasi</th>
                <th>Jenjang</th>
                <th>Keterangan</th>
                <th>Dibuat</th>
                <th>Aksi</th>
                <th>Edit</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($jurusans as $jurusan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $jurusan->kode }}</td>
                    <td>{{ $jurusan->nama }}</td>
                    <td>{{ $jurusan->akreditasi }}</td>
                    <td>{{ $jurusan->jenjang }}</td>
                    <td>{{ $jurusan->keterangan }}</td>
                    <td>{{ $jurusan->created_at->format('d-m-Y H:i') }}</td>
                    <td><a href="{{ url('/jurusan/' . $jurusan->id) }}">Detail</a></td>
                    <td><a href="{{ route('jurusan.edit', $jurusan->id) }}">Ubah</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Belum ada data jurusan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>