<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Mail\NewsletterWelcome;
use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactAndNewsletterTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_stores_the_message_and_notifies_the_team(): void
    {
        Mail::fake();

        $this->postJson('/api/v1/contact', [
            'name' => 'Paul Martin',
            'email' => 'paul@example.com',
            'subject' => 'custom',
            'message' => 'Nous voudrions un circuit de 5 jours.',
            'consent' => true,
        ])->assertCreated();

        $this->assertDatabaseHas('contact_messages', ['email' => 'paul@example.com', 'status' => 'new']);
        Mail::assertQueued(ContactMessageReceived::class);
    }

    public function test_contact_form_validates_fields(): void
    {
        $this->postJson('/api/v1/contact', ['name' => '', 'email' => 'pas-un-email', 'message' => 'court'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'subject', 'message', 'consent']);
    }

    public function test_honeypot_hides_spam_without_storing_it(): void
    {
        $this->postJson('/api/v1/contact', [
            'name' => 'Bot', 'email' => 'bot@example.com', 'subject' => 'other',
            'message' => 'Achetez nos produits maintenant', 'consent' => true, 'website' => 'http://spam.test',
        ])->assertCreated();

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_newsletter_subscription_and_unsubscription(): void
    {
        Mail::fake();

        $this->postJson('/api/v1/newsletter', ['email' => 'Lea@Example.com', 'locale' => 'en'])->assertCreated();
        $this->postJson('/api/v1/newsletter', ['email' => 'lea@example.com'])->assertCreated();

        $this->assertDatabaseCount('newsletter_subscribers', 1);
        Mail::assertQueued(NewsletterWelcome::class, 1);

        $subscriber = NewsletterSubscriber::first();
        $this->get('/newsletter/unsubscribe/'.$subscriber->token)->assertOk();
        $this->assertNotNull($subscriber->fresh()->unsubscribed_at);
    }
}
