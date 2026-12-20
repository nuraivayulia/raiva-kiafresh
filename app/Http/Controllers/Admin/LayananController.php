<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\LayananImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class LayananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $layanans = Layanan::latest()->paginate(10);

        return view('admin.layanan.index', compact('layanans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.layanan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(), $this->messages());
        $images = $request->file('images', []);
        unset($data['images']);

        $layanan = Layanan::create($data);
        $this->storeImages($layanan, $images);

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Data layanan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Layanan $layanan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Layanan $layanan): View
    {
        return view('admin.layanan.edit', compact('layanan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Layanan $layanan): RedirectResponse
    {
        $data = $request->validate($this->rules(), $this->messages());
        $images = $request->file('images', []);
        unset($data['images']);

        $layanan->update($data);
        $this->storeImages($layanan, $images);

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Data layanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Layanan $layanan): RedirectResponse
    {
        $imagePaths = $layanan->images()->pluck('image_path')->all();

        try {
            $layanan->delete();
        } catch (\Exception $e) {
            return redirect()->route('admin.layanan.index')
                ->with('error', 'Data layanan gagal dihapus.');
        }

        $this->deleteStoredImages($imagePaths);

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Data layanan berhasil dihapus.');
    }

    public function destroyImage(Layanan $layanan, LayananImage $image): RedirectResponse
    {
        $image = $layanan->images()->findOrFail($image->getKey());
        $this->deleteStoredImages([$image->image_path]);
        $image->delete();

        return redirect()->route('admin.layanan.edit', $layanan)
            ->with('success', 'Gambar layanan berhasil dihapus.');
    }

    public function rules(): array
    {
        return [
            'nama_layanan' => 'required|string|max:100',
            'harga_per_kg' => 'required|integer|min:0',
            'estimasi_hari' => 'required|integer|min:1',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|extensions:jpeg,jpg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'harga_per_kg.required' => 'Harga per kg wajib diisi.',
            'harga_per_kg.integer' => 'Harga per kg harus berupa angka.',
            'estimasi_hari.required' => 'Estimasi hari wajib diisi.',
            'estimasi_hari.integer' => 'Estimasi hari harus berupa angka.',
            'images.*.image' => 'Setiap file harus berupa gambar.',
            'images.*.mimes' => 'Gambar harus berformat JPEG, PNG, JPG, atau WEBP.',
            'images.*.extensions' => 'Ekstensi gambar harus JPEG, PNG, JPG, atau WEBP.',
            'images.*.max' => 'Ukuran setiap gambar maksimal 2 MB.',
        ];
    }

    /**
     * @param  array<int, UploadedFile>  $images
     */
    private function storeImages(Layanan $layanan, array $images): void
    {
        foreach ($images as $image) {
            $path = $image->store('products', 'public');

            if ($path === false) {
                throw new RuntimeException('Gambar layanan gagal disimpan.');
            }

            $layanan->images()->create(['image_path' => $path]);
        }
    }

    /**
     * @param  array<int, string>  $imagePaths
     */
    private function deleteStoredImages(array $imagePaths): void
    {
        $disk = Storage::disk('public');

        foreach ($imagePaths as $imagePath) {
            if ($disk->exists($imagePath) && ! $disk->delete($imagePath)) {
                throw new RuntimeException('File gambar layanan gagal dihapus.');
            }
        }
    }
}
