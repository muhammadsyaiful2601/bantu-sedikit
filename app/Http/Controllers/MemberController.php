<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use App\Models\VerificationToken;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class MemberController extends Controller
{
    public function index()
    {
        $members = User::where('role', 'member')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:members|unique:users',
            'no_telepon' => 'required|string|max:15',
            'alamat' => 'required|string',
            'password' => 'required|string|min:6'
        ]);

        // Buat record di tabel members
        $member = Member::create([
            'kode_member' => 'MB-' . strtoupper(Str::random(8)),
            'nama' => $request->nama,
            'email' => $request->email,
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
            'tanggal_daftar' => Carbon::now(),
            'status' => 'aktif'
        ]);

        // Buat akun User untuk login
        $user = User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'member',
            'is_verified' => false
        ]);

        // Generate token verifikasi
        VerificationToken::where('user_id', $user->id)->delete();
        $token = hash('sha256', $user->email . Str::random(32) . now());
        VerificationToken::create([
            'user_id' => $user->id,
            'token' => $token,
            'expired_at' => Carbon::now()->addDays(1)
        ]);

        // Kirim email verifikasi
        $verificationUrl = route('verify.account', ['token' => $token]);

        try {
            Mail::send('emails.verification', [
                'name' => $user->name,
                'verificationUrl' => $verificationUrl
            ], function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Verifikasi Akun - Perpustakaan');
            });
        } catch (\Exception $e) {
            Log::error('Mail Error: ' . $e->getMessage());
            return redirect()->route('members.index')
                ->with('warning', 'Member berhasil ditambahkan, tetapi gagal mengirim email verifikasi. Silakan kirim ulang dari halaman member.');
        }

        return redirect()->route('members.index')
            ->with('success', 'Member berhasil ditambahkan. Link verifikasi telah dikirim ke email ' . $user->email);
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $member = Member::where('email', $user->email)->firstOrFail();
        return view('members.edit', compact('user', 'member'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $member = Member::where('email', $user->email)->firstOrFail();

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email,' . $member->id . '|unique:users,email,' . $user->id,
            'no_telepon' => 'required|string|max:15',
            'alamat' => 'required|string',
            'status' => 'required|in:aktif,nonaktif',
            'password' => 'nullable|string|min:6'
        ]);

        // Update data member
        $member->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
            'status' => $request->status
        ]);

        // Update data user
        $userData = [
            'name' => $request->nama,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $userData['password'] = $request->password;
        }

        $user->update($userData);

        return redirect()->route('members.index')
            ->with('success', 'Member berhasil diupdate.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $member = Member::where('email', $user->email)->first();

        // Hapus token verifikasi jika ada
        VerificationToken::where('user_id', $user->id)->delete();

        // Hapus user
        $user->delete();

        // Hapus member jika ada
        if ($member) {
            $member->delete();
        }

        return redirect()->route('members.index')
            ->with('success', 'Akun member berhasil dihapus.');
    }

    /**
     * Kirim link verifikasi ke email member
     */
    public function sendVerification($id)
    {
        $user = User::findOrFail($id);

        if ($user->is_verified) {
            return redirect()->route('members.index')
                ->with('info', 'Akun ini sudah terverifikasi.');
        }

        // Hapus token lama
        VerificationToken::where('user_id', $user->id)->delete();

        // Buat token baru
        $token = hash('sha256', $user->email . Str::random(32) . now());

        VerificationToken::create([
            'user_id' => $user->id,
            'token' => $token,
            'expired_at' => Carbon::now()->addDays(1)
        ]);

        // Link verifikasi
        $verificationUrl = route('verify.account', ['token' => $token]);

        try {
            Mail::send('emails.verification', [
                'name' => $user->name,
                'verificationUrl' => $verificationUrl
            ], function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Verifikasi Akun - Perpustakaan');
            });
        } catch (\Exception $e) {
            Log::error('Mail Error: ' . $e->getMessage());
            return redirect()->route('members.index')
                ->with('error', 'Gagal mengirim email. Silakan coba lagi.');
        }

        return redirect()->route('members.index')
            ->with('success', 'Link verifikasi telah dikirim ke email ' . $user->email);
    }

    /**
     * Verifikasi akun via link
     */
    public function verifyAccount($token)
    {
        $verificationToken = VerificationToken::where('token', $token)->first();

        if (!$verificationToken || !$verificationToken->isValid()) {
            return redirect()->route('login')
                ->with('error', 'Link verifikasi tidak valid atau telah kadaluarsa.');
        }

        $user = $verificationToken->user;
        $user->is_verified = true;
        $user->save();

        // Hapus token setelah digunakan
        $verificationToken->delete();

        return redirect()->route('login')
            ->with('success', 'Akun Anda berhasil diverifikasi! Silakan login.');
    }
}
