<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KitchenMenu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MenuServiceController extends Controller
{
    private function formatMenu(KitchenMenu $menu): array
    {
        return [
            'id' => (int) $menu->id,
            'id_user' => (int) $menu->id_user,
            'nama_penyedia' => $menu->owner?->nama ?? 'Dapur Kitchen-Synch',
            'nomor_hp' => $menu->owner?->nomor_hp ?? '081234567890',
            'nama_jasa' => $menu->nama_jasa,
            'deskripsi_singkat' => $menu->deskripsi_singkat,
            'uraian_deskripsi' => $menu->uraian_deskripsi,
            'rating' => (int) $menu->rating,
            'gambar' => $menu->gambar ?: 'nasi_goreng.png',
        ];
    }

    public function index(): JsonResponse
    {
        $menus = KitchenMenu::with('owner')
            ->orderBy('id')
            ->get()
            ->map(fn (KitchenMenu $m) => $this->formatMenu($m))
            ->values();

        return response()->json([
            'message' => 'Sukses menampilkan semua data menu Kitchen-Synch',
            'error' => false,
            'data' => $menus,
        ]);
    }

    public function byUser(int $id): JsonResponse
    {
        $menus = KitchenMenu::with('owner')
            ->where('id_user', $id)
            ->orderBy('id')
            ->get()
            ->map(fn (KitchenMenu $m) => $this->formatMenu($m))
            ->values();

        return response()->json([
            'message' => 'Sukses menampilkan semua data menu pengguna',
            'error' => false,
            'data' => $menus,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $namaJasa = trim((string) $request->input('nama_jasa', ''));
        $deskripsiSingkat = trim((string) $request->input('deskripsi_singkat', ''));

        if ($namaJasa === '' || $deskripsiSingkat === '') {
            return response()->json([
                'message' => 'Nama menu dan deskripsi singkat wajib diisi!',
                'error' => true,
            ]);
        }

        $savedImage = 'nasi_goreng.png';
        $uploadedFile = $request->file('file') ?? collect($request->allFiles())->first();
        if ($uploadedFile) {
            $targetDir = public_path('service_images');
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $ext = strtolower($uploadedFile->getClientOriginalExtension() ?: 'jpg');
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                $ext = 'jpg';
            }
            $savedImage = 'menu-'.round(microtime(true) * 1000).'.'.$ext;
            $uploadedFile->move($targetDir, $savedImage);
        }

        KitchenMenu::create([
            'id_user' => (int) ($request->input('id_user') ?: 1),
            'nama_jasa' => $namaJasa,
            'deskripsi_singkat' => $deskripsiSingkat,
            'uraian_deskripsi' => trim((string) $request->input('uraian_deskripsi', '-')),
            'rating' => (int) $request->input('rating', 0),
            'gambar' => $savedImage,
        ]);

        return response()->json([
            'message' => 'Berhasil menambahkan menu Kitchen-Synch',
            'error' => false,
        ]);
    }

    public function updateWithImage(Request $request): JsonResponse
    {
        $id = (int) ($request->input('id') ?? $request->input('id_jasa') ?? 0);
        $menu = KitchenMenu::find($id);

        if (!$menu) {
            return response()->json([
                'message' => 'Data menu tidak ditemukan!',
                'error' => true,
            ]);
        }

        $uploadedFile = $request->file('file') ?? collect($request->allFiles())->first();
        if ($uploadedFile) {
            $targetDir = public_path('service_images');
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $ext = strtolower($uploadedFile->getClientOriginalExtension() ?: 'jpg');
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                $ext = 'jpg';
            }
            $savedImage = 'menu-'.round(microtime(true) * 1000).'.'.$ext;
            $uploadedFile->move($targetDir, $savedImage);
            $menu->gambar = $savedImage;
        }

        $menu->nama_jasa = trim((string) $request->input('nama_jasa', $menu->nama_jasa));
        $menu->deskripsi_singkat = trim((string) $request->input('deskripsi_singkat', $menu->deskripsi_singkat));
        $menu->uraian_deskripsi = trim((string) $request->input('uraian_deskripsi', $menu->uraian_deskripsi));
        $menu->save();

        return response()->json([
            'message' => 'Berhasil mengubah data menu',
            'error' => false,
        ]);
    }

    public function updateWithoutImage(Request $request, int $id): JsonResponse
    {
        $menu = KitchenMenu::find($id);

        if (!$menu) {
            return response()->json([
                'message' => 'Data menu tidak ditemukan!',
                'error' => true,
            ]);
        }

        $menu->nama_jasa = trim((string) $request->input('nama_jasa', $menu->nama_jasa));
        $menu->deskripsi_singkat = trim((string) $request->input('deskripsi_singkat', $menu->deskripsi_singkat));
        $menu->uraian_deskripsi = trim((string) $request->input('uraian_deskripsi', $menu->uraian_deskripsi));
        $menu->save();

        return response()->json([
            'message' => 'Berhasil mengubah data menu',
            'error' => false,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $menu = KitchenMenu::find($id);

        if (!$menu) {
            return response()->json([
                'message' => 'Data menu tidak ditemukan!',
                'error' => true,
            ]);
        }

        $menu->delete();

        return response()->json([
            'message' => 'Berhasil menghapus data menu',
            'error' => false,
        ]);
    }
}
