<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class AdminApprovalController extends Controller
{
    // Tampilkan daftar user admin yang belum di-approve
    public function index()
    {
        $pendingAdmins = User::where('is_admin', 0)->where('email', 'like', '%@%')->get();
        $adminki = User::get();
        return view('admin.approval-index', compact('pendingAdmins', 'adminki'));
    }

    // Approve admin
    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->is_admin = 1;
        $user->save();
        return redirect()->route('admin.approval.index')->with('success', 'Admin berhasil diverifikasi!');
    }

    // Hapus admin aktif
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        // Tidak boleh hapus super admin
        if (strtolower($user->email) === 'admin@go.id') {
            return redirect()->route('admin.approval.index')->with('error', 'Super admin tidak dapat dihapus!');
        }
        $user->delete();
        return redirect()->route('admin.approval.index')->with('success', 'Admin berhasil dihapus!');
    }

    public function editProfile()
    {
        $user = auth()->user();
        return view('admin.edit-profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'name' => 'required|string|max:255',
            'current_password' => 'required',
            'password' => 'nullable|string|min:8|confirmed',
        ]);
        // Cek password lama
        if (!\Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak cocok'])->withInput();
        }
        $user->name = $request->name;
        if ($request->password) {
            $user->password = bcrypt($request->password);
        }
        $user->is_admin = 1; // pastikan tetap admin
        $user->save();
        auth()->logout();
        return redirect()->route('login')->with('success', 'Profile berhasil diupdate. Silakan login ulang.');
    }

    public function checkPassword(Request $request)
    {
        $user = auth()->user();
        $valid = \Hash::check($request->password, $user->password);
        return response()->json(['valid' => $valid]);
    }
}
