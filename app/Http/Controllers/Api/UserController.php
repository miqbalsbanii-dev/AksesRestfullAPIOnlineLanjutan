<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KitchenUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'message' => 'Sukses menampilkan semua data user',
            'error' => false,
            'data' => KitchenUser::orderBy('id')->get(),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $user = KitchenUser::find($id);
        if (!$user) {
            return response()->json([
                'message' => 'User tidak ditemukan!',
                'error' => true,
                'data' => null,
            ]);
        }

        return response()->json([
            'message' => 'Sukses menampilkan data user',
            'error' => false,
            'data' => $user,
        ]);
    }

    public function login(Request $request): JsonResponse
    {
        $email = strtolower(trim((string) $request->query('email', $request->input('email', ''))));
        $password = (string) $request->query('password', $request->input('password', ''));

        $user = KitchenUser::whereRaw('LOWER(email) = ?', [$email])->first();

        if (!$user) {
            return response()->json([
                'message' => 'User tidak terdaftar!',
                'error' => true,
                'data' => null,
            ]);
        }

        $validPassword = Hash::check($password, $user->password)
            || hash('sha256', $password) === $user->password
            || $password === $user->password;

        if (!$validPassword) {
            return response()->json([
                'message' => 'Password user tidak cocok!',
                'error' => true,
                'data' => null,
            ]);
        }

        return response()->json([
            'message' => 'Login berhasil',
            'error' => false,
            'data' => $user,
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        $nama = trim((string) $request->input('nama', ''));
        $email = strtolower(trim((string) $request->input('email', '')));
        $password = (string) $request->input('password', '');

        if ($nama === '' || $email === '' || $password === '') {
            return response()->json([
                'message' => 'Nama, email, dan password wajib diisi!',
                'error' => true,
            ]);
        }

        if (KitchenUser::whereRaw('LOWER(email) = ?', [$email])->exists()) {
            return response()->json([
                'message' => 'Email user telah terdaftar, silahkan pilih yang lain!',
                'error' => true,
            ]);
        }

        KitchenUser::create([
            'nama' => $nama,
            'tanggal_lahir' => trim((string) $request->input('tanggal_lahir', '-')),
            'jenis_kelamin' => trim((string) $request->input('jenis_kelamin', 'Pria')),
            'nomor_hp' => trim((string) $request->input('nomor_hp', '-')),
            'alamat' => trim((string) $request->input('alamat', '-')),
            'email' => $email,
            'password' => Hash::make($password),
            'gambar' => $request->input('gambar') ?: 'default_user.png',
        ]);

        return response()->json([
            'message' => 'Berhasil menambahkan user baru',
            'error' => false,
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $id = (int) $request->input('id', 0);
        $user = KitchenUser::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'User tidak ditemukan!',
                'error' => true,
            ]);
        }

        $newEmail = strtolower(trim((string) $request->input('email', $user->email)));
        $duplicate = KitchenUser::where('id', '!=', $id)
            ->whereRaw('LOWER(email) = ?', [$newEmail])
            ->exists();

        if ($duplicate) {
            return response()->json([
                'message' => 'Email user tidak bisa digunakan, silahkan pilih yang lain!',
                'error' => true,
            ]);
        }

        $user->nama = trim((string) $request->input('nama', $user->nama));
        $user->tanggal_lahir = trim((string) $request->input('tanggal_lahir', $user->tanggal_lahir));
        $user->jenis_kelamin = trim((string) $request->input('jenis_kelamin', $user->jenis_kelamin));
        $user->nomor_hp = trim((string) $request->input('nomor_hp', $user->nomor_hp));
        $user->alamat = trim((string) $request->input('alamat', $user->alamat));
        $user->email = $newEmail;

        $newPassword = (string) $request->input('password', '');
        if (trim($newPassword) !== '') {
            $user->password = Hash::make($newPassword);
        }

        $user->save();

        return response()->json([
            'message' => 'Berhasil mengubah data user',
            'error' => false,
        ]);
    }

    public function updatePhoto(Request $request): JsonResponse
    {
        $id = (int) ($request->input('id') ?? $request->input('id_user') ?? 0);
        $user = KitchenUser::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'User tidak ditemukan!',
                'error' => true,
                'data' => null,
            ]);
        }

        $uploadedFile = $request->file('file') ?? collect($request->allFiles())->first();
        if (!$uploadedFile) {
            return response()->json([
                'message' => 'File foto profil tidak ditemukan!',
                'error' => true,
                'data' => null,
            ]);
        }

        $targetDir = public_path('profile_images');
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $ext = strtolower($uploadedFile->getClientOriginalExtension() ?: 'jpg');
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            $ext = 'jpg';
        }

        $fileName = 'user-'.$id.'-'.round(microtime(true) * 1000).'.'.$ext;
        $uploadedFile->move($targetDir, $fileName);

        $user->gambar = $fileName;
        $user->save();

        return response()->json([
            'message' => 'Berhasil mengubah foto profil',
            'error' => false,
            'data' => $user,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $user = KitchenUser::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'User tidak ditemukan!',
                'error' => true,
            ]);
        }

        $user->delete();

        return response()->json([
            'message' => 'Berhasil menghapus user',
            'error' => false,
        ]);
    }
}
