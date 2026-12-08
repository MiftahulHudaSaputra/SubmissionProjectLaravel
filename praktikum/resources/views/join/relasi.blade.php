@extends('layouts.app')
@section('judul', 'Relasi: Anggota dan Buku yang Dipinjam')
@section('isi')
<table>
  <tr><th>No</th><th>Anggota</th><th>Judul Buku</th><th>Tanggal Pinjam</th></tr>
  @foreach ($data as $row)
  <tr>
    <td>{{ $loop->iteration }}</td><td>{{ $row->anggota->nama }}</td>
    <td>{{ $row->book->judul }}</td><td>{{ $row->tanggal_pinjam }}</td>
  </tr>
  @endforeach
</table>
@endsection