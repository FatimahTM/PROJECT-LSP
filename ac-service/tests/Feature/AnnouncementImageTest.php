<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnnouncementImageTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->admin = User::factory()->create(['role' => 'admin', 'status' => 'diterima']);
    }

    private function make(?string $image = null): Announcement
    {
        return Announcement::create([
            'user_id' => $this->admin->id, 'title' => 'Judul', 'content' => 'Isi', 'image' => $image,
        ]);
    }

    public function test_tambah_tanpa_gambar(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.pengumuman.store'), ['title' => 'A', 'content' => 'B'])
            ->assertRedirect(route('admin.pengumuman.index'));

        $this->assertNull(Announcement::first()->image);
    }

    public function test_tambah_dengan_gambar(): void
    {
        $this->actingAs($this->admin)->post(route('admin.pengumuman.store'), [
            'title' => 'A', 'content' => 'B', 'image' => UploadedFile::fake()->image('a.jpg'),
        ])->assertSessionHasNoErrors();

        Storage::disk('public')->assertExists(Announcement::first()->image);
    }

    public function test_tolak_file_bukan_gambar(): void
    {
        $this->actingAs($this->admin)->post(route('admin.pengumuman.store'), [
            'title' => 'A', 'content' => 'B', 'image' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors('image');

        $this->assertSame(0, Announcement::count());
    }

    public function test_edit_tanpa_file_gambar_tetap(): void
    {
        $path = UploadedFile::fake()->image('lama.jpg')->store('pengumuman', 'public');
        $a = $this->make($path);

        $this->actingAs($this->admin)->put(route('admin.pengumuman.update', $a), ['title' => 'Baru', 'content' => 'Isi']);

        $this->assertSame($path, $a->fresh()->image);
        Storage::disk('public')->assertExists($path);
    }

    public function test_edit_tambah_gambar_ke_pengumuman_tanpa_gambar(): void
    {
        $a = $this->make();

        $this->actingAs($this->admin)->put(route('admin.pengumuman.update', $a), [
            'title' => 'A', 'content' => 'B', 'image' => UploadedFile::fake()->image('baru.png'),
        ]);

        Storage::disk('public')->assertExists($a->fresh()->image);
    }

    public function test_edit_ganti_gambar_menghapus_file_lama(): void
    {
        $old = UploadedFile::fake()->image('lama.jpg')->store('pengumuman', 'public');
        $a = $this->make($old);

        $this->actingAs($this->admin)->put(route('admin.pengumuman.update', $a), [
            'title' => 'A', 'content' => 'B', 'image' => UploadedFile::fake()->image('baru.jpg'),
        ]);

        $new = $a->fresh()->image;
        $this->assertNotSame($old, $new);
        Storage::disk('public')->assertExists($new);
        Storage::disk('public')->assertMissing($old);
    }

    public function test_edit_hapus_gambar(): void
    {
        $old = UploadedFile::fake()->image('lama.jpg')->store('pengumuman', 'public');
        $a = $this->make($old);

        $this->actingAs($this->admin)->put(route('admin.pengumuman.update', $a), [
            'title' => 'A', 'content' => 'B', 'remove_image' => '1',
        ]);

        $this->assertNull($a->fresh()->image);
        Storage::disk('public')->assertMissing($old);
    }

    public function test_hapus_pengumuman_menghapus_gambar(): void
    {
        $old = UploadedFile::fake()->image('lama.jpg')->store('pengumuman', 'public');
        $a = $this->make($old);

        $this->actingAs($this->admin)->delete(route('admin.pengumuman.destroy', $a));

        $this->assertModelMissing($a);
        Storage::disk('public')->assertMissing($old);
    }

    public function test_halaman_form_tampil(): void
    {
        $a = $this->make(UploadedFile::fake()->image('x.jpg')->store('pengumuman', 'public'));

        $this->actingAs($this->admin)->get(route('admin.pengumuman.create'))->assertOk()->assertSee('enctype="multipart/form-data"', false);
        $this->actingAs($this->admin)->get(route('admin.pengumuman.edit', $a))->assertOk()->assertSee('Hapus gambar ini');
        $this->actingAs($this->admin)->get(route('admin.pengumuman.index'))->assertOk()->assertSee('announce-thumb', false);
    }
}
