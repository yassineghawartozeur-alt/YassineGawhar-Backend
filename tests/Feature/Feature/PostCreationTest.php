<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_a_post_with_valid_data(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $image = UploadedFile::fake()->image('meuble.png', 800, 600);

        $response = $this->actingAs($user)->post(route('posts.store'), [
            'title' => 'Salon moderne à Tozeur',
            'author' => 'Yassine',
            'description' => 'Description détaillée du salon en bois massif avec finition soignée.',
            'image' => $image,
        ]);

        $response->assertRedirect(route('posts.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('posts', [
            'title' => 'Salon moderne à Tozeur',
            'author' => 'Yassine',
        ]);

        $post = Post::where('title', 'Salon moderne à Tozeur')->first();
        $this->assertNotNull($post);
        $this->assertNotNull($post->image);
        Storage::disk('public')->assertExists($post->image);
    }
}