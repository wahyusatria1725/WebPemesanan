<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * @OA\Info(
 * title="Burjo App API Documentation",
 * version="1.0.0",
 * description="Dokumentasi API untuk manajemen Menu Admin menggunakan Laravel Passport"
 * )
 *
 * @OA\Server(
 * url="http://localhost:8000",
 * description="Local API Server"
 * )
 *
 * @OA\SecurityScheme(
 * securityScheme="bearerAuth",
 * type="http",
 * scheme="bearer",
 * bearerFormat="JWT",
 * description="Masukkan Access Token yang didapat dari /oauth/token"
 * )
 */
class MenuController extends Controller
{
    /**
     * @OA\Get(
     * path="/api/admin/menus",
     * operationId="getMenuList",
     * tags={"Menus"},
     * summary="Ambil semua daftar menu",
     * description="Mengambil semua data menu yang diurutkan berdasarkan tanggal terbaru",
     * security={{"bearerAuth":{}}},
     * @OA\Response(response=200, description="Berhasil mengambil data"),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function index()
    {
        $menus = Menu::orderBy('created_at', 'desc')->get();
        return response()->json(['data' => $menus], 200);
    }

    /**
     * @OA\Post(
     * path="/api/admin/menus",
     * operationId="storeMenu",
     * tags={"Menus"},
     * summary="Tambah menu baru",
     * description="Menyimpan data menu baru ke database beserta upload gambar",
     * security={{"bearerAuth":{}}},
     * @OA\RequestBody(
     * required=true,
     * @OA\MediaType(
     * mediaType="multipart/form-data",
     * @OA\Schema(
     * required={"name", "price"},
     * @OA\Property(property="name", type="string", example="Nasi Goreng"),
     * @OA\Property(property="description", type="string", example="Nasi goreng dengan telur mata sapi"),
     * @OA\Property(property="price", type="number", format="float", example=15000),
     * @OA\Property(property="image", type="string", format="binary", description="File gambar menu")
     * )
     * )
     * ),
     * @OA\Response(response=201, description="Menu created"),
     * @OA\Response(response=422, description="Validasi gagal"),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menu_images', 'public');
        }

        $menu = Menu::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'image' => $imagePath,
        ]);

        return response()->json(['message' => 'Menu created', 'data' => $menu], 201);
    }

    /**
     * @OA\Put(
     * path="/api/admin/menus/{id}",
     * operationId="updateMenu",
     * tags={"Menus"},
     * summary="Update data menu",
     * description="Memperbarui data menu berdasarkan ID yang diberikan",
     * security={{"bearerAuth":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * description="ID dari menu yang ingin diupdate",
     * required=true,
     * @OA\Schema(type="integer")
     * ),
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * @OA\Property(property="name", type="string", example="Nasi Goreng Spesial"),
     * @OA\Property(property="description", type="string", example="Update deskripsi"),
     * @OA\Property(property="price", type="number", format="float", example=18000)
     * )
     * ),
     * @OA\Response(response=200, description="Menu updated"),
     * @OA\Response(response=404, description="Menu not found"),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $menu->image = $request->file('image')->store('menu_images', 'public');
        }

        if (isset($validated['name'])) $menu->name = $validated['name'];
        if (array_key_exists('description', $validated)) $menu->description = $validated['description'];
        if (isset($validated['price'])) $menu->price = $validated['price'];

        $menu->save();

        return response()->json(['message' => 'Menu updated', 'data' => $menu], 200);
    }

    /**
     * @OA\Delete(
     * path="/api/admin/menus/{id}",
     * operationId="deleteMenu",
     * tags={"Menus"},
     * summary="Hapus menu",
     * description="Menghapus data menu dari database dan menghapus file gambarnya",
     * security={{"bearerAuth":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * description="ID dari menu yang ingin dihapus",
     * required=true,
     * @OA\Schema(type="integer")
     * ),
     * @OA\Response(response=200, description="Menu deleted"),
     * @OA\Response(response=404, description="Menu not found"),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function destroy(Menu $menu)
    {
        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }
        $menu->delete();

        return response()->json(['message' => 'Menu deleted'], 200);
    }
}