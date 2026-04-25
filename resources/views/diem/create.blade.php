@extends('layouts.app')

@section('content')

<h2>Thêm điểm</h2>

<form method="POST" action="/diem/store">
    @csrf

    <label>Sinh viên:</label>
    <select name="sinh_vien_id">
        @foreach($sinhviens as $sv)
            <option value="{{ $sv->id }}">{{ $sv->ten_sinh_vien }}</option>
        @endforeach
    </select><br><br>

    <label>Điểm chuyên cần:</label>
    <input type="text" name="diem_chuyen_can"><br><br>

    <label>Điểm giữa kỳ:</label>
    <input type="text" name="diem_giua_ky"><br><br>

    <button type="submit">Lưu</button>
</form>

@endsection