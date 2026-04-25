@extends('layouts.app')

@section('content')

<h2>Sửa điểm</h2>

<form method="POST" action="/diem/update/{{ $diem->id }}">
    @csrf

    <label>Sinh viên:</label>
    <select name="sinh_vien_id">
        @foreach($sinhviens as $sv)
            <option value="{{ $sv->id }}"
                {{ $sv->id == $diem->sinh_vien_id ? 'selected' : '' }}>
                {{ $sv->ten_sinh_vien }}
            </option>
        @endforeach
    </select><br><br>

    <label>Điểm chuyên cần:</label>
    <input type="text" name="diem_chuyen_can" value="{{ $diem->diem_chuyen_can }}"><br><br>

    <label>Điểm giữa kỳ:</label>
    <input type="text" name="diem_giua_ky" value="{{ $diem->diem_giua_ky }}"><br><br>

    <button type="submit">Cập nhật</button>
</form>

@endsection