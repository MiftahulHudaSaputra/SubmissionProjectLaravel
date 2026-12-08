@extends('layouts.app')
@section('judul', 'Aktif: Anggota yang Meminjam Buku')
@section('isi')
<table>
  <tr><th>No</th><th>Nama</th></tr>
  @foreach ($data as $row)
  <tr>
    <td>{{ $loop->iteration }}</td><td>{{ $row->nama }}</td>
  </tr>
  @endforeach
</table>
@endsection