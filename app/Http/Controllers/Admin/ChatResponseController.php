<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatResponse;
use Illuminate\Http\Request;

class ChatResponseController extends Controller
{
    public function index()
    {
        $chatResponses = ChatResponse::paginate(15);
        return view('admin.chat-responses.index', compact('chatResponses'));
    }

    public function create()
    {
        return view('admin.chat-responses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type'    => 'required|in:welcome,response',
            'content' => 'required|string',
        ]);

        ChatResponse::create($validated);

        return redirect()->route('admin.chat-responses.index')
            ->with('success', 'Chat response berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $chatResponse = ChatResponse::findOrFail($id);
        return view('admin.chat-responses.edit', compact('chatResponse'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'type'    => 'required|in:welcome,response',
            'content' => 'required|string',
        ]);

        ChatResponse::findOrFail($id)->update($validated);

        return redirect()->route('admin.chat-responses.index')
            ->with('success', 'Chat response berhasil diperbarui.');
    }

    public function destroy($id)
    {
        ChatResponse::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Chat response berhasil dihapus.');
    }
}
