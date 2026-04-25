<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NguyenThienNam;

class SinhVienController extends Controller
{
    public function index()
    {
        $sinhviens = NguyenThienNam::all();
        return view('sinhvien.index', compact('sinhviens'));
    }

    public function create()
    {
        return view('sinhvien.create');
    }

    public function store(Request $request)
    {
        NguyenThienNam::create([
            'ten_sinh_vien' => $request->ten_sinh_vien
        ]);

        return redirect('/sinhvien');
    }

    public function edit($id)
    {
        $sv = NguyenThienNam::findOrFail($id);
        return view('sinhvien.edit', compact('sv'));
    }

    public function update(Request $request, $id)
    {
        $sv = NguyenThienNam::findOrFail($id);

        $sv->update([
            'ten_sinh_vien' => $request->ten_sinh_vien
        ]);

        return redirect('/sinhvien');
    }

    public function destroy($id)
    {
        $sv = NguyenThienNam::findOrFail($id);
        $sv->delete();

        return redirect('/sinhvien');
    }
}