@extends('layouts.app')

@section('content')

<h2>Sửa sinh viên</h2>

<form method="POST" action="/sinhvien/update/{{ $sv->id }}">
    @csrf

    <label>Tên sinh viên:</label>
    <input type="text" name="ten_sinh_vien" value="{{ $sv->ten_sinh_vien }}"><br><br>

    <button type="submit">Cập nhật</button>
</form>

@endsection