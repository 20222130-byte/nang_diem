<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NguyenThienNam;
use App\Models\Diem;

class DiemController extends Controller
{
    public function index()
    {
        $sinhviens = NguyenThienNam::with('diems')->get();
        return view('diem.index', compact('sinhviens'));
    }

    public function create()
    {
        $sinhviens = NguyenThienNam::all();
        return view('diem.create', compact('sinhviens'));
    }

    public function store(Request $request)
    {
        Diem::create([
            'sinh_vien_id' => $request->sinh_vien_id,
            'diem_chuyen_can' => $request->diem_chuyen_can,
            'diem_giua_ky' => $request->diem_giua_ky
        ]);

        return redirect('/diem');
    }

    public function edit($id)
    {
        $diem = Diem::findOrFail($id);
        $sinhviens = NguyenThienNam::all();

        return view('diem.edit', compact('diem', 'sinhviens'));
    }

    public function update(Request $request, $id)
    {
        $diem = Diem::findOrFail($id);

        $diem->update([
            'sinh_vien_id' => $request->sinh_vien_id,
            'diem_chuyen_can' => $request->diem_chuyen_can,
            'diem_giua_ky' => $request->diem_giua_ky
        ]);

        return redirect('/diem');
    }

    public function destroy($id)
    {
        $diem = Diem::findOrFail($id);
        $diem->delete();

        return redirect('/diem');
    }
}