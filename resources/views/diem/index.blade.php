@extends('layouts.app')

@section('content')

<h2>Danh sách điểm</h2>

<a href="/diem/create">➕ Thêm điểm</a>

<table>
    <tr>
        <th>ID</th>
        <th>Tên sinh viên</th>
        <th>Chuyên cần</th>
        <th>Giữa kỳ</th>
        <th>Hành động</th>
    </tr>

@foreach($sinhviens as $sv)
    @foreach($sv->diems as $d)
    <tr>
        <td>{{ $d->id }}</td>
        <td>{{ $sv->ten_sinh_vien }}</td>
        <td>{{ $d->diem_chuyen_can }}</td>
        <td>{{ $d->diem_giua_ky }}</td>
        <td>
            <a href="/diem/edit/{{ $d->id }}">Sửa</a> |
            <a href="/diem/delete/{{ $d->id }}" onclick="return confirm('Xóa?')">Xóa</a>
        </td>
    </tr>
    @endforeach
@endforeach

</table>

@endsection