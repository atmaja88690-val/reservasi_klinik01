<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::paginate(15);
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string',
            'subtitle'       => 'nullable|string',
            'cta'            => 'nullable|string',
            'original_price' => 'nullable|string',
            'discount_price' => 'nullable|string',
            'note'           => 'nullable|string',
            'image'          => 'nullable|string',
            'color'          => 'nullable|string',
        ]);

        Banner::create($validated);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $banner = Banner::findOrFail($id);
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title'          => 'required|string',
            'subtitle'       => 'nullable|string',
            'cta'            => 'nullable|string',
            'original_price' => 'nullable|string',
            'discount_price' => 'nullable|string',
            'note'           => 'nullable|string',
            'image'          => 'nullable|string',
            'color'          => 'nullable|string',
        ]);

        Banner::findOrFail($id)->update($validated);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Banner::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Banner berhasil dihapus.');
    }
}
