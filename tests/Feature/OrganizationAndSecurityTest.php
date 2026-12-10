<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Note;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_category_keeps_notes_with_null_category(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['user_id' => $user->id, 'name' => 'Temp']);
        $note = Note::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Keep Me',
            'color' => 'default',
        ]);

        $this->actingAs($user)->delete(route('categories.destroy', $category))->assertRedirect();

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        $this->assertDatabaseHas('notes', ['id' => $note->id, 'category_id' => null]);
    }

    public function test_user_cannot_access_or_modify_another_users_resources(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $category = Category::create(['user_id' => $owner->id, 'name' => 'Private Cat']);
        $tag = Tag::create(['user_id' => $owner->id, 'name' => 'private-tag']);
        $note = Note::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'title' => 'Secret Note',
            'color' => 'default',
        ]);

        // Intruder cannot edit, update, delete, pin, or archive owner's note
        $this->actingAs($intruder)->get(route('notes.edit', $note))->assertForbidden();
        $this->actingAs($intruder)->put(route('notes.update', $note), ['title' => 'Hacked', 'color' => 'default'])->assertForbidden();
        $this->actingAs($intruder)->delete(route('notes.destroy', $note))->assertForbidden();
        $this->actingAs($intruder)->patch(route('notes.pin', $note))->assertForbidden();
        $this->actingAs($intruder)->patch(route('notes.archive.toggle', $note))->assertForbidden();

        // Intruder cannot update or delete owner's category or tag
        $this->actingAs($intruder)->put(route('categories.update', $category), ['name' => 'Hacked'])->assertForbidden();
        $this->actingAs($intruder)->delete(route('categories.destroy', $category))->assertForbidden();
        $this->actingAs($intruder)->put(route('tags.update', $tag), ['name' => 'hacked'])->assertForbidden();
        $this->actingAs($intruder)->delete(route('tags.destroy', $tag))->assertForbidden();

        // Intruder cannot attach owner's category or tag to intruder's own note
        $this->actingAs($intruder)
            ->post(route('notes.store'), [
                'title' => 'Intruder Note',
                'category_id' => $category->id,
                'tags' => [$tag->id],
                'color' => 'default',
            ])
            ->assertSessionHasErrors(['category_id', 'tags.0']);
    }

    public function test_user_can_update_profile_and_password(): void
    {
        $user = User::factory()->create(['password' => bcrypt('OldPass123!')]);

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => 'Updated Name',
                'email' => 'updated@example.com',
            ])
            ->assertRedirect();

        $user->refresh();
        $this->assertSame('Updated Name', $user->name);
        $this->assertSame('updated@example.com', $user->email);

        $this->actingAs($user)
            ->put(route('profile.password'), [
                'current_password' => 'OldPass123!',
                'password' => 'NewPass123!',
                'password_confirmation' => 'NewPass123!',
            ])
            ->assertRedirect();
    }
}
