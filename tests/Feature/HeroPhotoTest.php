<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HeroPhotoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::flushMemo();
        Storage::fake('public');
    }

    public function test_admin_can_upload_replace_and_remove_public_portrait(): void
    {
        $this->withSession(['admin_id' => 1, '_token' => 'hero-test-token']);
        $this->get('/admin/texts')->assertOk()->assertSee('heroPhotoForm');
        $this->post('/admin/texts/hero-photo', [
            '_token' => 'hero-test-token',
            'hero_photo' => UploadedFile::fake()->image('photo-1.png', 320, 400),
        ])->assertSessionHasNoErrors()->assertRedirect();

        $first = Setting::get('hero_photo');
        Storage::disk('public')->assertExists($first);
        $this->get('/')->assertOk()->assertSee('uploads/'.$first)->assertSee('hero-portrait');
        $this->get('/en')->assertOk()->assertSee('uploads/'.$first);

        $this->post('/admin/texts/hero-photo', [
            '_token' => 'hero-test-token',
            'hero_photo' => UploadedFile::fake()->image('photo-2.jpg', 400, 500),
        ])->assertSessionHasNoErrors()->assertRedirect();
        $second = Setting::get('hero_photo');
        $this->assertNotSame($first, $second);
        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($second);

        $this->delete('/admin/texts/hero-photo')->assertStatus(419);
        $this->delete('/admin/texts/hero-photo', ['_token' => 'hero-test-token'])->assertRedirect();
        Storage::disk('public')->assertMissing($second);
        $this->get('/')->assertOk()->assertDontSee('uploads/'.$second)->assertSee('hero-solo');
    }

    public function test_guest_cannot_upload_portrait_and_invalid_upload_is_rejected(): void
    {
        $this->post('/admin/texts/hero-photo', [
            'hero_photo' => UploadedFile::fake()->image('photo.png'),
        ])->assertRedirect(route('login'));

        $this->withSession(['admin_id' => 1, '_token' => 'hero-test-token'])->post('/admin/texts/hero-photo', [
            '_token' => 'hero-test-token',
            'hero_photo' => UploadedFile::fake()->create('not-image.php', 1),
        ])->assertSessionHasErrors('hero_photo');
        $this->assertNull(Setting::get('hero_photo'));
    }
}
