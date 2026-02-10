<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
class printNilai extends Controller
{
    //
    public function rekapNilaiDanCetakPdf()
    {
        $users = User::with('nilai')->get();

        $data = [];

        foreach ($users as $user) {
            $nilaiPre = $user->nilai?->pretest;
            $nilaiPost = $user->nilai?->posttest;

            $data[] = [
                'nama' => $user->name,
                'email' => $user->email,
                'pretest' => is_numeric($nilaiPre) ? $nilaiPre . '%' : '-',
                'posttest' => is_numeric($nilaiPost) ? $nilaiPost . '%' : '-',
            ];

            // $pdf = app('dompdf.wrapper')->loadView('admin.print.rekapitulasinilai', ['users' => $data]);
            // return $pdf->download('rekap-nilai.pdf');
        }
        // return view('admin.print.rekapitulasinilai', ['users' => $data]);
        $pdf = app('dompdf.wrapper')->loadView('print.nilaiPdf', ['users' => $data]);
        return $pdf->download('rekap-nilai.pdf');
    }
}
