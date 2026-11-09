<?php

namespace Tests\Feature;

use App\Mail\NewInquiry;
use App\Models\Inquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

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
            'topic' => 'brand-identity',
            'message' => 'We are launching a new product line and need a brand identity.',
        ], $overrides);
    }

    public function test_topic_can_be_preselected_from_the_query_string(): void
    {
        $this->get('/contact?topic=digital')
            ->assertOk()
            ->assertSee('<option value="digital" selected', false);
    }

    public function test_enquiry_is_stored_and_team_is_notified(): void
    {
        Mail::fake();
        config(['zarin.contact.inbox' => 'team@example.test']);

        $this->post('/contact', $this->validData())
            ->assertRedirect(route('contact'))
            ->assertSessionHas('status', 'sent');

        $inquiry = Inquiry::sole();
        $this->assertSame('Amina Juma', $inquiry->name);
        $this->assertSame('brand-identity', $inquiry->topic);
        $this->assertSame('Brand identity & graphic design', $inquiry->topicLabel());

        Mail::assertSent(NewInquiry::class, fn (NewInquiry $mail) => $mail->hasTo('team@example.test')
            && $mail->hasReplyTo('amina@example.test')
            && $mail->inquiry->is($inquiry));
    }

    public function test_success_message_is_shown_after_submitting(): void
    {
        $this->followingRedirects()
            ->post('/contact', $this->validData())
            ->assertOk()
            ->assertSee('your message is on its way');
    }

    public function test_no_mail_is_sent_when_no_inbox_is_configured(): void
    {
        Mail::fake();
        config(['zarin.contact.inbox' => null]);

        $this->post('/contact', $this->validData())->assertRedirect(route('contact'));

        $this->assertDatabaseCount('inquiries', 1);
        Mail::assertNothingSent();
    }

    public function test_enquiry_is_kept_even_if_mail_delivery_fails(): void
    {
        config(['zarin.contact.inbox' => 'team@example.test']);
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP down'));

        $this->post('/contact', $this->validData())
            ->assertRedirect(route('contact'))
            ->assertSessionHas('status', 'sent');

        $this->assertDatabaseCount('inquiries', 1);
    }

    public function test_required_fields_are_validated(): void
    {
        $this->from('/contact')
            ->post('/contact', [])
            ->assertRedirect('/contact')
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_invalid_values_are_rejected(): void
    {
        $this->from('/contact')
            ->post('/contact', $this->validData([
                'email' => 'not-an-email',
                'phone' => 'call me maybe',
                'topic' => 'hacking',
                'message' => 'Hi',
            ]))
            ->assertSessionHasErrors(['email', 'phone', 'topic', 'message']);

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_honeypot_submissions_are_silently_discarded(): void
    {
        Mail::fake();
        config(['zarin.contact.inbox' => 'team@example.test']);

        $this->post('/contact', $this->validData(['website' => 'https://spam.example']))
            ->assertRedirect(route('contact'))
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
