<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Models\ContactMessage;
use App\Laravel\Requests\PageRequest;

class ContactInboxController extends Controller
{
    public function index(PageRequest $request)
    {
        $query = ContactMessage::latest();

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        if ($request->input('status') === 'unread') {
            $query->where('is_read', false);
        } elseif ($request->input('status') === 'read') {
            $query->where('is_read', true);
        }

        $this->data['messages'] = $query->paginate(10)->withQueryString();
        $this->data['unread_count'] = ContactMessage::where('is_read', false)->count();
        $this->data['page_title'] = 'Contact Inbox | AMS Admin Portal';

        return view('backoffice.contact-inbox.index', $this->data);
    }

    public function show(PageRequest $request, $id)
    {
        $message = ContactMessage::findOrFail($id);

        if (!$message->is_read) {
            $message->update(['is_read' => true]);
        }

        $this->data['message'] = $message;
        $this->data['page_title'] = 'Contact Message | AMS Admin Portal';

        return view('backoffice.contact-inbox.show', $this->data);
    }

    public function toggleRead(PageRequest $request, $id)
    {
        $message = ContactMessage::findOrFail($id);

        $message->update([
            'is_read' => !$message->is_read
        ]);

        return redirect()->back()
            ->with('notification-status', 'success')
            ->with(
                'notification-msg',
                $message->is_read
                    ? 'Message marked as read.'
                    : 'Message marked as unread.'
            );
    }

    public function destroy(PageRequest $request, $id)
    {
        ContactMessage::findOrFail($id)->delete();

        return redirect()
            ->route('backoffice.contact-inbox.index')
            ->with('notification-status', 'success')
            ->with('notification-msg', 'Message deleted successfully.');
    }
}