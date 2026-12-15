<?php

namespace Tests\Feature\Admin;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MessageManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_messages_list_with_unread_counter_and_search(): void
    {
        ContactMessage::factory()->create(['subject' => 'Question taille']);
        ContactMessage::factory()->create(['subject' => 'Livraison Tanger'])->markAsRead();
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.messages.index'))->assertOk()->assertSee('1 non lu(s)');
        $this->actingAs($admin)->get(route('admin.messages.index', ['q' => 'tanger']))->assertSee('Livraison Tanger')->assertDontSee('Question taille');
        $this->actingAs($admin)->get(route('admin.messages.index', ['filtre' => 'non-lus']))->assertSee('Question taille')->assertDontSee('Livraison Tanger');
    }

    public function test_viewing_marks_as_read_and_offers_replies(): void
    {
        $message = ContactMessage::factory()->create(['phone' => '0612345678']);

        $this->actingAs($this->admin())->get(route('admin.messages.show', $message))
            ->assertOk()
            ->assertSee('mailto:'.$message->email, false)
            ->assertSee('https://wa.me/212612345678', false);

        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_admin_can_delete_message(): void
    {
        $message = ContactMessage::factory()->create();

        $this->actingAs($this->admin())->delete(route('admin.messages.destroy', $message))->assertRedirect(route('admin.messages.index'));
        $this->assertModelMissing($message);
    }
}
