<?php

namespace Tests\Feature;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Nadia',
            'email' => 'nadia@example.com',
            'phone' => '0661234567',
            'subject' => 'Disponibilité',
            'message' => 'Bonjour, le pyjama sera-t-il dispo en XL ?',
            'website' => '',
            'form_token' => Crypt::encryptString((string) (time() - 10)),
        ], $overrides);
    }

    public function test_message_is_stored_and_forwarded_to_inbox(): void
    {
        Mail::fake();
        config(['shop.contact_inbox' => 'inbox@bzhomewear.ma']);

        $this->post(route('contact.store'), $this->payload())->assertRedirect(route('contact'))->assertSessionHas('success');

        $this->assertSame('Disponibilité', ContactMessage::sole()->subject);
        Mail::assertSent(ContactMessageReceived::class, fn ($m) => $m->hasTo('inbox@bzhomewear.ma') && $m->hasReplyTo('nadia@example.com'));
    }

    public function test_message_is_kept_even_if_forwarding_fails(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP down'));

        $this->post(route('contact.store'), $this->payload())->assertSessionHas('success');
        $this->assertSame(1, ContactMessage::count());
    }

    public function test_honeypot_blocks_bots(): void
    {
        $this->post(route('contact.store'), $this->payload(['website' => 'http://spam.example']))->assertSessionHasErrors('website');
        $this->assertSame(0, ContactMessage::count());
    }

    public function test_too_fast_or_forged_submissions_are_rejected(): void
    {
        $this->post(route('contact.store'), $this->payload(['form_token' => ContactRequest::token()]))->assertSessionHasErrors('message');
        $this->post(route('contact.store'), $this->payload(['form_token' => 'forged']))->assertSessionHasErrors('message');
        $this->assertSame(0, ContactMessage::count());
    }

    public function test_contact_form_is_rate_limited(): void
    {
        Mail::fake();
        for ($i = 0; $i < 3; $i++) {
            $this->post(route('contact.store'), $this->payload());
        }
        $this->post(route('contact.store'), $this->payload())->assertStatus(429);
    }
}
