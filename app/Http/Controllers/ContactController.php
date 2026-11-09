<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Mail\NewInquiry;
use App\Models\Inquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class ContactController extends Controller
{
    public function create(Request $request): View
    {
        $topics = config('zarin.enquiry_topics');
        $topic = $request->query('topic');

        return view('pages.contact', [
            'topics' => $topics,
            'selectedTopic' => is_string($topic) && array_key_exists($topic, $topics) ? $topic : null,
        ]);
    }

    public function store(StoreInquiryRequest $request): RedirectResponse
    {
        // Honeypot: bots fill every field. Pretend everything went fine.
        if ($request->filled('website')) {
            return to_route('contact')->with('status', 'sent');
        }

        $inquiry = Inquiry::create($request->safe()->except('website') + [
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
        ]);

        if ($inbox = config('zarin.contact.inbox')) {
            try {
                Mail::to($inbox)->send(new NewInquiry($inquiry));
            } catch (Throwable $exception) {
                // The enquiry is safely stored in the database; never lose it because mail failed.
                Log::error('Could not send new-inquiry notification.', [
                    'inquiry_id' => $inquiry->id,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return to_route('contact')->with('status', 'sent');
    }
}
