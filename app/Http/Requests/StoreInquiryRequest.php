<?php

namespace App\Http\Requests;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\-\s]{6,40}$/'],
            'company' => ['nullable', 'string', 'max:150'],
            'service' => ['required', 'string', Rule::in($this->serviceOptions())],
            'budget' => ['nullable', 'string', Rule::in(config('zarin.budgets'))],
            'details' => ['required', 'string', 'min:10', 'max:5000'],
            'consent' => ['accepted'],
            // Honeypot – must stay empty (hidden from real visitors).
            'website' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return list<string>
     */
    private function serviceOptions(): array
    {
        return Service::query()->pluck('offerings')->flatten()
            ->concat(config('zarin.extra_enquiry_options'))
            ->all();
    }

    /**
     * Return to the form itself, not the top of the page, when something needs fixing.
     */
    protected function getRedirectUrl(): string
    {
        return route('contact').'#project-form';
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number.',
            'service.required' => 'Please select a service.',
            'details.required' => 'Please tell us about your project.',
            'details.min' => 'Tell us a little more about your project (at least 10 characters).',
            'consent.accepted' => 'Please confirm that we may contact you about this enquiry.',
        ];
    }
}
