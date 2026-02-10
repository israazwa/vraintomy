<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Soal\jawaban;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Nilai;

class manageUsers extends Controller
{
    //
    public function destroy($id)
    {
        if (auth::id() == $id) {
            return redirect()->route('admin.list-users')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'Akun berhasil ditendang.');
    }

    public function ubahPeran($id)
    {
        if (auth::id() == $id) {
            return redirect()->back()->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
        }

        $user = User::findOrFail($id);

        // Toggle peran
        $user->role = $user->role === 'admin' ? 'user' : 'admin';
        $user->save();

        return redirect()->route('admin.list-users')->with('success', 'Peran pengguna berhasil diperbarui.');
    }
    public function resetJawaban($id)
    {
        $user = User::findOrFail($id);

        // Hapus semua jawaban milik user
        Jawaban::where('user_id', $user->id)->delete();
        Nilai::truncate();
        return redirect()->route('admin.list-users')->with('success', 'Jawaban pengguna berhasil direset.');
    }
    public function resetSemuaJawaban()
    {
        Jawaban::truncate();

        // Set semua nilai pretest & posttest jadi null
        Nilai::query()->update([
            'pretest' => null,
            'posttest' => null,
        ]);

        return redirect()->route('admin.list-users')->with('success', 'Semua jawaban berhasil direset.');
    }
    public function resetPosttest($id)
    {
        $user = User::findOrFail($id);
        $deleted = jawaban::where('user_id', $user->id)
            ->where('tipe', 'posttest')
            ->delete();

        Nilai::where('user_id', $user->id)
            ->update(['posttest' => null]);


        return redirect()->back()->with('success', "Jawaban posttest untuk {$user->name} berhasil direset.");
    }
}
