<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::paginate(15);
        return view('admin.messages.index', compact('messages'));
    }

    public function create()
    {
        return view('admin.messages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'   => 'required|string',
            'content' => 'required|string',
            'preview' => 'nullable|string',
            'date'    => 'nullable|string',
        ]);

        Message::create($validated);

        return redirect()->route('admin.messages.index')
            ->with('success', 'Pesan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $message = Message::findOrFail($id);
        return view('admin.messages.edit', compact('message'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title'   => 'required|string',
            'content' => 'required|string',
            'preview' => 'nullable|string',
            'date'    => 'nullable|string',
        ]);

        Message::findOrFail($id)->update($validated);

        return redirect()->route('admin.messages.index')
            ->with('success', 'Pesan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Message::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Pesan berhasil dihapus.');
    }
}
