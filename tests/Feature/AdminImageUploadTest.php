<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminImageUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_a_project_image(): void
    {
        Storage::fake('public');

        $response = $this->withSession(['admin_logged_in' => true])
            ->post(route('admin.projects.store'), [
                'title_en' => 'Project One',
                'title_ar' => 'مشروع واحد',
                'description_en' => 'Project description',
                'description_ar' => 'وصف المشروع',
                'location_en' => 'Doha',
                'location_ar' => 'الدوحة',
                'category' => 'commercial',
                'status_en' => 'Ongoing',
                'status_ar' => 'جارٍ',
                'sort_order' => 1,
                'is_active' => 1,
                'image' => UploadedFile::fake()->image('project-one.jpg'),
            ]);

        $response->assertRedirect(route('admin.projects.index'));

        $project = DB::table('projects')->first();

        $this->assertNotNull($project);
        $this->assertStringStartsWith(url('/storage/'), $project->image_url);

        $relativePath = ltrim(parse_url($project->image_url, PHP_URL_PATH), '/');
        $storedPath = str_replace('storage/', '', $relativePath);

        $this->assertTrue(Storage::disk('public')->exists($storedPath));
    }

    public function test_admin_can_upload_an_expertise_image(): void
    {
        Storage::fake('public');

        $response = $this->withSession(['admin_logged_in' => true])
            ->post(route('admin.expertise.store'), [
                'title_en' => 'Building Construction',
                'title_ar' => 'إنشاء المباني',
                'sort_order' => 2,
                'is_active' => 1,
                'image' => UploadedFile::fake()->image('expertise-one.png'),
            ]);

        $response->assertRedirect(route('admin.expertise.index'));

        $item = DB::table('expertise')->first();

        $this->assertNotNull($item);
        $this->assertStringStartsWith(url('/storage/'), $item->image_url);

        $relativePath = ltrim(parse_url($item->image_url, PHP_URL_PATH), '/');
        $storedPath = str_replace('storage/', '', $relativePath);

        $this->assertTrue(Storage::disk('public')->exists($storedPath));
    }
}
