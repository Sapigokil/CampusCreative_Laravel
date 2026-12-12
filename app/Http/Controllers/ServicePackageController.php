<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServicePackage;
use Illuminate\Http\Request;

class ServicePackageController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::orderBy('order_position', 'asc')->get();

        $query = ServicePackage::with('service')
            ->orderBy('service_id', 'asc')
            ->orderBy('order_position', 'asc');

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }

        $packages = $query->get();

        return view('admin.beranda.service.paket.index', compact('packages', 'services'));
    }

    public function create(Request $request)
    {
        $package = new ServicePackage();
        if ($request->filled('service_id')) {
            $package->service_id = $request->service_id;
        }

        $services = Service::orderBy('order_position', 'asc')->get();

        return view('admin.beranda.service.paket.form', compact('package', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id'     => 'required|exists:services,id',
            'name'           => 'required|string|max:255',
            'subtitle'       => 'nullable|string|max:255',
            'price_prefix'   => 'nullable|string|max:100',
            'price'          => 'required|string|max:255',
            'features'       => 'required|string',
            'note'           => 'nullable|string|max:255',
            'is_popular'     => 'nullable|boolean',
            'order_position' => 'required|integer|min:1',
            'is_active'      => 'required|boolean',
        ]);

        $validated['is_popular'] = $request->boolean('is_popular');

        ServicePackage::create($validated);

        return redirect()->route('admin.beranda.service-packages.index', ['service_id' => $validated['service_id']])
            ->with('success', 'Opsi paket layanan berhasil ditambahkan.');
    }

    public function edit(ServicePackage $servicePackage)
    {
        $package = $servicePackage;
        $services = Service::orderBy('order_position', 'asc')->get();

        return view('admin.beranda.service.paket.form', compact('package', 'services'));
    }

    public function update(Request $request, ServicePackage $servicePackage)
    {
        $validated = $request->validate([
            'service_id'     => 'required|exists:services,id',
            'name'           => 'required|string|max:255',
            'subtitle'       => 'nullable|string|max:255',
            'price_prefix'   => 'nullable|string|max:100',
            'price'          => 'required|string|max:255',
            'features'       => 'required|string',
            'note'           => 'nullable|string|max:255',
            'is_popular'     => 'nullable|boolean',
            'order_position' => 'required|integer|min:1',
            'is_active'      => 'required|boolean',
        ]);

        $validated['is_popular'] = $request->boolean('is_popular');

        $servicePackage->update($validated);

        return redirect()->route('admin.beranda.service-packages.index', ['service_id' => $validated['service_id']])
            ->with('success', 'Opsi paket layanan berhasil diperbarui.');
    }

    public function destroy(ServicePackage $servicePackage)
    {
        $serviceId = $servicePackage->service_id;
        $servicePackage->delete();

        return redirect()->route('admin.beranda.service-packages.index', ['service_id' => $serviceId])
            ->with('success', 'Opsi paket layanan berhasil dihapus.');
    }

    
}