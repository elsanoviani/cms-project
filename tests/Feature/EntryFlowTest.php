<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\ContentType;

class EntryFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_publish_and_fetch_public()
    {
        $this->seed(); // Role & User demo

        $admin = User::where('email','admin@example.com')->first();

        $this->actingAs($admin); // session auth

        $ct = ContentType::create(['name'=>'Blog Post','slug'=>'blog-post']);

        // create entry (draft)
        $res = $this->postJson("/api/admin/content-types/{$ct->id}/entries", [
            'data' => ['title' => 'Hello', 'body' => 'World'],
        ]);
        $res->assertStatus(201);
        $entryId = $res->json('id');

        // publish
        $res2 = $this->putJson("/api/admin/content-types/{$ct->id}/entries/{$entryId}", [
            'status' => 'published',
        ]);
        $res2->assertOk();

        // fetch public
        $list = $this->getJson('/api/content/blog-post');
        $list->assertOk()->assertJsonFragment(['status'=>'published']);
    }
}
