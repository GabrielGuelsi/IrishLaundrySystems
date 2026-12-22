<?php

namespace Tests\Feature;

use App\Models\ContactSubmission;
use App\Models\Equipment;
use App\Models\Lead;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function asAdmin(): static
    {
        return $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@example.com']);
    }

    private function equipment(array $data = []): Equipment
    {
        return Equipment::create($data + ['name' => 'WS6', 'slug' => 'ws6', 'category' => 'commercial-washers', 'is_active' => true]);
    }

    private function enquiry(): ContactSubmission
    {
        return ContactSubmission::create(['name' => 'Ann', 'company' => 'Hotel', 'email' => 'a@example.com', 'phone' => '1', 'location' => 'Dublin', 'sector' => 'other', 'request_type' => 'other', 'urgency' => 'planning', 'gdpr_consent' => true]);
    }

    public function test_every_admin_route_requires_login(): void
    {
        // Records with id 1, so a route that forgot the login check would really open.
        $this->equipment();
        Post::create(['type' => 'guide', 'title' => 'Guide', 'slug' => 'guide']);
        $this->enquiry();
        PostCategory::create(['name' => 'C', 'slug' => 'c']);
        Lead::create(['type' => 'newsletter', 'email' => 'a@example.com']);

        $checked = 0;
        foreach (Route::getRoutes() as $route) {
            if (! str_starts_with($route->uri(), 'admin') || in_array($route->getName(), ['admin.login', 'admin.login.post'], true)) {
                continue;
            }
            $url = '/'.preg_replace('/\{\w+\}/', '1', $route->uri());
            foreach (array_diff($route->methods(), ['HEAD']) as $method) {
                $this->call($method, $url)->assertRedirect(route('admin.login'));
                $checked++;
            }
        }
        $this->assertGreaterThan(15, $checked);
    }

    public function test_login(): void
    {
        config(['app.admin_email' => 'admin@example.com', 'app.admin_password' => Hash::make('correct')]);

        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->get('/admin/equipment')->assertRedirect(route('admin.login'));

        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'correct'])->assertRedirect(route('admin.equipment.index'));
        $this->get('/admin/equipment')->assertOk();

        $this->post('/admin/logout');
        $this->get('/admin/equipment')->assertRedirect(route('admin.login'));
    }

    public function test_empty_credentials_never_log_in(): void
    {
        config(['app.admin_email' => null, 'app.admin_password' => null]);
        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'x'])->assertSessionHasErrors('email');
    }

    public function test_admin_pages_open(): void
    {
        $item = $this->equipment();
        $post = Post::create(['type' => 'guide', 'title' => 'Guide', 'slug' => 'guide']);
        $sub = $this->enquiry();

        foreach (['equipment', 'equipment/create', "equipment/{$item->id}/edit", 'posts', 'posts/create', "posts/{$post->id}/edit", 'categories', 'leads', 'integrations', 'submissions', "submissions/{$sub->id}"] as $path) {
            $this->asAdmin()->get("/admin/$path")->assertOk();
        }
    }

    public function test_equipment_can_be_created_edited_hidden_and_deleted(): void
    {
        Storage::fake('public');
        $data = ['name' => 'New Washer', 'category' => 'commercial-washers', 'capacity' => '8 kg', 'specs' => '{"Main":{"Spin":"High"}}', 'is_active' => '1', 'sort_order' => 3];

        $this->asAdmin()->post('/admin/equipment', $data + ['image' => UploadedFile::fake()->create('a.jpg', 10, 'image/jpeg')])->assertSessionHasNoErrors();
        $item = Equipment::where('slug', 'new-washer')->firstOrFail();
        $this->assertSame(['Main' => ['Spin' => 'High']], $item->specs);
        $this->assertTrue($item->is_active);
        Storage::disk('public')->assertExists($old = $item->image_path);

        $this->put("/admin/equipment/{$item->id}", ['name' => 'Renamed'] + $data + ['image' => UploadedFile::fake()->create('b.jpg', 10, 'image/jpeg')])->assertSessionHasNoErrors();
        $item->refresh();
        $this->assertSame(['Renamed', 'new-washer'], [$item->name, $item->slug]);
        Storage::disk('public')->assertMissing($old);

        $this->patch("/admin/equipment/{$item->id}/toggle");
        $this->assertFalse($item->refresh()->is_active);

        $this->delete("/admin/equipment/{$item->id}");
        $this->assertSame(0, Equipment::where('slug', 'new-washer')->count());
    }

    public function test_posts_are_saved_clean_and_published(): void
    {
        Storage::fake('public');
        $slug = $this->equipment(['name' => 'TD6', 'slug' => 'td6-test'])->slug;

        $this->asAdmin()->post('/admin/posts', [
            'type' => 'article', 'title' => 'First post', 'is_published' => '1', 'related_equipment' => [$slug],
            'body' => '<p onclick="x()">Hello <script>alert(1)</script><a href="javascript:x()">link</a></p>',
        ])->assertSessionHasNoErrors();

        $post = Post::where('slug', 'first-post')->firstOrFail();
        $this->assertStringContainsString('Hello', $post->body);
        foreach (['script', 'onclick', 'javascript'] as $bad) {
            $this->assertStringNotContainsString($bad, $post->body);
        }
        $this->get('/resources/first-post')->assertOk()->assertSee('TD6');

        $this->patch("/admin/posts/{$post->id}/toggle");
        $this->get('/resources/first-post')->assertNotFound();

        $this->delete("/admin/posts/{$post->id}");
        $this->assertNull($post->fresh());
    }

    public function test_guide_file_must_be_a_pdf(): void
    {
        Storage::fake('public');
        $this->asAdmin()->post('/admin/posts', ['type' => 'guide', 'title' => 'G', 'file' => UploadedFile::fake()->create('a.exe', 10, 'application/octet-stream')])->assertSessionHasErrors('file');
        $this->assertSame(0, Post::count());
    }
}
