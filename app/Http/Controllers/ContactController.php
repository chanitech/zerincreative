<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Mail\NewInquiry;
use App\Models\Inquiry;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('pages.contact', ['services' => Service::query()->ordered()->get()]);
    }

    public function store(StoreInquiryRequest $request): RedirectResponse
    {
        $done = redirect()->to(route('contact').'#project-form')->with('status', 'sent');

        // Honeypot: bots fill every field. Pretend everything went fine.
        if ($request->filled('website')) {
            return $done;
        }

        $data = $request->validated();

        $inquiry = Inquiry::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'company' => $data['company'] ?? null,
            'topic' => $data['service'],
            'budget' => $data['budget'] ?? null,
            'message' => $data['details'],
            'consented_at' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
        ]);

        try {
            Mail::to(config('zarin.inbox'))->send(new NewInquiry($inquiry));
        } catch (Throwable $exception) {
            // The enquiry is safely stored in the database; never lose it because mail failed.
            Log::error('Could not send new-inquiry notification.', [
                'inquiry_id' => $inquiry->id,
                'error' => $exception->getMessage(),
            ]);
        }

        return $done;
    }
}
