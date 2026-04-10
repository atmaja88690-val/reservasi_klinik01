<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::paginate(15);
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string',
            'price'       => 'required|numeric|min:0',
            'icon'        => 'nullable|string',
            'route'       => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        Service::create($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'        => 'required|string',
            'price'       => 'required|numeric|min:0',
            'icon'        => 'nullable|string',
            'route'       => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        Service::findOrFail($id)->update($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);

        if ($service->appointments()->exists()) {
            return redirect()->back()
                ->with('error', 'Service tidak dapat dihapus karena memiliki appointment terkait.');
        }

        $service->delete();

        return redirect()->back()->with('success', 'Service berhasil dihapus.');
    }
}
