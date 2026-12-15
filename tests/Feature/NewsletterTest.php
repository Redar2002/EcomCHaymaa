<?php

namespace Tests\Feature;

use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsletterTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_subscribe_once(): void
    {
        $this->postJson(route('newsletter.store'), ['email' => 'Fan@Example.com'])->assertOk()->assertJsonPath('ok', true);
        $this->postJson(route('newsletter.store'), ['email' => 'fan@example.com'])->assertOk();

        $this->assertSame(['fan@example.com'], NewsletterSubscriber::pluck('email')->all());
    }

    public function test_invalid_email_and_bots_are_rejected(): void
    {
        $this->postJson(route('newsletter.store'), ['email' => 'nope'])->assertJsonValidationErrors('email');
        $this->postJson(route('newsletter.store'), ['email' => 'bot@example.com', 'website' => 'x'])->assertJsonValidationErrors('website');
        $this->assertSame(0, NewsletterSubscriber::count());
    }

    public function test_classic_form_submission_redirects_back(): void
    {
        $this->from('/')->post(route('newsletter.store'), ['email' => 'a@example.com'])
            ->assertRedirect('/')
            ->assertSessionHas('newsletter_success');
    }
}
