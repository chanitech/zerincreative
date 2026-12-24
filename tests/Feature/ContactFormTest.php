<?php

namespace Tests\Feature;

use App\Mail\NewInquiry;
use App\Models\Inquiry;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ServiceSeeder::class);
        config(['zarin.inbox' => 'team@example.test']);
    }

    /**
     * @return array<string, string>
     */
    private function validData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Amina Juma',
            'email' => 'amina@example.test',
            'phone' => '+255 712 345 678',
            'company' => 'Amina Foods',
            'service' => 'Logo and brand identity',
            'budget' => 'TZS 500,000 to 2,000,000',
            'details' => 'We are launching a new product line and need a brand identity.',
            'consent' => '1',
        ], $overrides);
    }

    private function formUrl(): string
    {
        return route('contact').'#project-form';
    }

    public function test_service_can_be_preselected_from_the_query_string(): void
    {
        $this->get('/contact?service=ShulePRO')->assertOk()->assertSee('<option selected>ShulePRO</option>', false);
        $this->get('/contact?service=UI%2FUX+design')->assertSee('<option selected>UI/UX design</option>', false);
        $this->get('/contact?service[]=x')->assertOk();
    }

    public function test_enquiry_is_stored_and_team_is_notified(): void
    {
        Mail::fake();

        $this->post('/contact', $this->validData())
            ->assertRedirect($this->formUrl())
            ->assertSessionHas('status', 'sent');

        $inquiry = Inquiry::sole();
        $this->assertSame('Amina Juma', $inquiry->name);
        $this->assertSame('Logo and brand identity', $inquiry->topic);
        $this->assertSame('TZS 500,000 to 2,000,000', $inquiry->budget);
        $this->assertStringContainsString('new product line', $inquiry->message);
        $this->assertNotNull($inquiry->consented_at);

        Mail::assertSent(NewInquiry::class, fn (NewInquiry $mail) => $mail->hasTo('team@example.test')
            && $mail->hasReplyTo('amina@example.test')
            && $mail->inquiry->is($inquiry));
    }

    public function test_notification_email_contains_the_enquiry(): void
    {
        $this->post('/contact', $this->validData(['budget' => '']));

        (new NewInquiry(Inquiry::sole()))
            ->assertSeeInHtml('Logo and brand identity')
            ->assertSeeInHtml('Prefer to discuss')
            ->assertSeeInHtml('new product line');
    }

    public function test_success_message_is_shown_after_submitting(): void
    {
        $this->followingRedirects()
            ->post('/contact', $this->validData(['service' => 'Not sure yet', 'phone' => '', 'company' => '']))
            ->assertOk()
            ->assertSee('Your enquiry has been sent.');
    }

    public function test_enquiry_is_kept_even_if_mail_delivery_fails(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP down'));

        $this->post('/contact', $this->validData())->assertSessionHas('status', 'sent');

        $this->assertDatabaseCount('inquiries', 1);
    }

    public function test_required_fields_and_consent_are_validated(): void
    {
        $this->post('/contact', [])
            ->assertRedirect($this->formUrl())
            ->assertSessionHasErrors(['name', 'email', 'service', 'details', 'consent']);

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_invalid_values_are_rejected_and_input_is_kept(): void
    {
        $this->followingRedirects()
            ->post('/contact', $this->validData([
                'email' => 'not-an-email',
                'phone' => 'call me maybe',
                'service' => 'hacking',
                'budget' => 'a million',
                'details' => 'Hi',
            ]))
            ->assertSee('Please enter a valid phone number.')
            ->assertSee('at least 10 characters')
            ->assertSee('value="Amina Juma"', false);

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_honeypot_submissions_are_silently_discarded(): void
    {
        Mail::fake();

        $this->post('/contact', $this->validData(['website' => 'https://spam.example']))
            ->assertSessionHas('status', 'sent');

        $this->assertDatabaseCount('inquiries', 0);
        Mail::assertNothingSent();
    }

    public function test_submissions_are_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/contact', $this->validData())->assertRedirect();
        }

        $this->post('/contact', $this->validData())->assertTooManyRequests();
    }
}
