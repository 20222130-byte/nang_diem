@extends('layouts.app')

@section('content')

<h2>Thêm sinh viên</h2>

<form method="POST" action="/sinhvien/store">
    @csrf

    <label>Tên sinh viên:</label>
    <input type="text" name="ten_sinh_vien"><br><br>

    <button type="submit">Lưu</button>
</form>

@endsection