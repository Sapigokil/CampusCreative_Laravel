<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('order_position', 'asc')->get();
        return view('admin.beranda.service.index', compact('services'));
    }

    public function create()
    {
        $service = new Service();
        return view('admin.beranda.service.form', compact('service'));
    }

    public function store(Request $request)
    {
        $rules = [
            'thumbnail'      => ($request->isMethod('post') ? 'required' : 'nullable') . '|image|mimes:jpeg,png,jpg,webp|max:2048',
            'title'          => 'required|string|max:255',
            'features'       => 'required|string',
            'detail_content' => 'nullable|string',
            'price'          => 'required|string|max:255',
            'price_strike'   => 'nullable|string|max:255',
            'button_url'     => 'nullable|string|max:255',
            'order_position' => 'required|integer|min:1',
            'is_active'      => 'required|boolean',
        ];

        $messages = [
            'thumbnail.required' => 'Gambar thumbnail wajib diunggah.',
            'thumbnail.uploaded' => 'File gagal diunggah ke server. Pastikan ukuran file tidak melebihi batas maksimal server (2MB) dan koneksi stabil.',
            'thumbnail.image'    => 'File yang dipilih harus berupa gambar yang valid.',
            'thumbnail.mimes'    => 'Format gambar tidak didukung. Gunakan format: JPEG, PNG, JPG, atau WEBP.',
            'thumbnail.max'      => 'Ukuran gambar terlalu besar. Maksimal ukuran file adalah 2MB (2048 KB).',
        ];

        $request->validate($rules, $messages);

        $data = $request->all();
        $data['detail_content'] = $request->input('detail_content');

        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('beranda/service', 'public');
            $data['thumbnail'] = $thumbnailPath;
        }

        Service::create($data);

        return redirect()->route('admin.beranda.services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('admin.beranda.service.form', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'thumbnail'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'title'          => 'required|string|max:255',
            'features'       => 'required|string',
            'detail_content' => 'nullable|string',
            'price'          => 'required|string|max:255',
            'price_strike'   => 'nullable|string|max:255',
            'button_url'     => 'nullable|string|max:255',
            'order_position' => 'required|integer',
            'is_active'      => 'required|boolean',
        ]);

        $data = $request->all();
        $data['detail_content'] = $request->input('detail_content');

        if ($request->hasFile('thumbnail')) {
            if ($service->thumbnail && Storage::disk('public')->exists($service->thumbnail)) {
                Storage::disk('public')->delete($service->thumbnail);
            }
            $thumbnailPath = $request->file('thumbnail')->store('beranda/service', 'public');
            $data['thumbnail'] = $thumbnailPath;
        }

        $service->update($data);

        return redirect()->route('admin.beranda.services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        if ($service->thumbnail && Storage::disk('public')->exists($service->thumbnail)) {
            Storage::disk('public')->delete($service->thumbnail);
        }
        
        $service->delete();

        return redirect()->route('admin.beranda.services.index')->with('success', 'Layanan berhasil dihapus.');
    }
}