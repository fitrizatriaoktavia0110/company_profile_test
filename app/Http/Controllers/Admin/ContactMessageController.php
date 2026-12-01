<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactMessageController extends Controller
{
    public function index()
    {
        return view('admin.messages.index', ['messages' => ContactMessage::orderByDesc('created_at')->get()]);
    }

    public function update(Request $request, ContactMessage $message)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['unread', 'read', 'replied', 'archived'])],
            'admin_notes' => ['nullable', 'string'],
        ]);

        if ($data['status'] === 'replied' && ! $message->replied_at) {
            $data['replied_at'] = now();
        }

        $message->update($data);

        return back()->with('success', 'Pesan diperbarui.');
    }
}
