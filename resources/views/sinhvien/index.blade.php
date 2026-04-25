@extends('layouts.app')

@section('content')

<h2>Danh sách sinh viên</h2>

<a href="/sinhvien/create">➕ Thêm sinh viên</a>

<table>
    <tr>
        <th>ID</th>
        <th>Tên sinh viên</th>
        <th>Hành động</th>
    </tr>

@foreach($sinhviens as $sv)
<tr>
    <td>{{ $sv->id }}</td>
    <td>{{ $sv->ten_sinh_vien }}</td>
    <td>
        <a href="/sinhvien/edit/{{ $sv->id }}">Sửa</a> |
        <a href="/sinhvien/delete/{{ $sv->id }}" onclick="return confirm('Xóa?')">Xóa</a>
    </td>
</tr>
@endforeach

</table>

@endsection