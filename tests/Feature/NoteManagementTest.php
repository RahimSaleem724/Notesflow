<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Note;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_edit_and_search_notes(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['user_id' => $user->id, 'name' => 'Work']);
        $tagA = Tag::create(['user_id' => $user->id, 'name' => 'urgent']);
        $tagB = Tag::create(['user_id' => $user->id, 'name' => 'meeting']);

        $this->actingAs($user)
            ->post(route('notes.store'), [
                'title' => 'Sprint Planning',
                'content' => 'Review Q4 roadmap items',
                'category_id' => $category->id,
                'tags' => [$tagA->id, $tagB->id],
                'color' => 'sky',
                'is_pinned' => '1',
                'is_favorite' => '1',
            ])
            ->assertRedirect(route('dashboard'));

        $note = Note::firstOrFail();
        $this->assertSame('Sprint Planning', $note->title);
        $this->assertTrue($note->is_pinned);
        $this->assertTrue($note->is_favorite);
        $this->assertCount(2, $note->tags);

        // Update note
        $this->actingAs($user)
            ->put(route('notes.update', $note), [
                'title' => 'Updated Sprint Planning',
                'content' => 'Updated roadmap details',
                'category_id' => $category->id,
                'tags' => [$tagA->id],
                'color' => 'amber',
            ])
            ->assertRedirect(route('notes.edit', $note));

        $note->refresh();
        $this->assertSame('Updated Sprint Planning', $note->title);
        $this->assertSame('amber', $note->color);
        $this->assertCount(1, $note->tags);

        // Search & filter
        $this->actingAs($user)
            ->get(route('notes.index', ['search' => 'Updated', 'category' => $category->id, 'tag' => $tagA->id]))
            ->assertOk()
            ->assertSee('Updated Sprint Planning');
    }

    public function test_empty_title_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('notes.store'), [
                'title' => '   ',
                'content' => 'Body',
                'color' => 'default',
            ])
            ->assertSessionHasErrors('title');
    }

    public function test_pin_favorite_archive_and_trash_lifecycle(): void
    {
        $user = User::factory()->create();
        $note = Note::create([
            'user_id' => $user->id,
            'title' => 'Lifecycle Note',
            'content' => 'Testing state transitions',
            'color' => 'default',
        ]);

        // Pin & Favorite
        $this->actingAs($user)->patch(route('notes.pin', $note))->assertRedirect();
        $this->actingAs($user)->patch(route('notes.favorite', $note))->assertRedirect();
        $note->refresh();
        $this->assertTrue($note->is_pinned);
        $this->assertTrue($note->is_favorite);

        // Favorites page shows it
        $this->actingAs($user)->get(route('notes.favorites'))->assertOk()->assertSee('Lifecycle Note');

        // Archive hides from dashboard & shows in archive
        $this->actingAs($user)->patch(route('notes.archive.toggle', $note))->assertRedirect();
        $note->refresh();
        $this->assertTrue($note->is_archived);
        $this->assertFalse($note->is_pinned);

        $this->actingAs($user)->get(route('dashboard'))->assertOk()->assertDontSee('Lifecycle Note');
        $this->actingAs($user)->get(route('notes.archive'))->assertOk()->assertSee('Lifecycle Note');

        // Soft delete -> Trash -> Restore -> Force delete
        $this->actingAs($user)->delete(route('notes.destroy', $note))->assertRedirect();
        $this->assertSoftDeleted('notes', ['id' => $note->id]);

        $this->actingAs($user)->get(route('notes.trash'))->assertOk()->assertSee('Lifecycle Note');

        $this->actingAs($user)->patch(route('notes.restore', $note->id))->assertRedirect();
        $this->assertNotSoftDeleted('notes', ['id' => $note->id]);

        $this->actingAs($user)->delete(route('notes.destroy', $note));
        $this->actingAs($user)->delete(route('notes.force-delete', $note->id))->assertRedirect();
        $this->assertDatabaseMissing('notes', ['id' => $note->id]);
    }
}
