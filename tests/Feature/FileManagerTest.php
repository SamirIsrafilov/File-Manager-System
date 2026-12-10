<?php

namespace Tests\Feature;

use App\Models\File;
use App\Models\Folder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Illuminate\Filesystem\FilesystemAdapter;

class FileManagerTest extends TestCase
{
    use RefreshDatabase;


    private FilesystemAdapter $disk;

    protected function setUp(): void
    {
        parent::setUp();
        $this->disk = Storage::fake(File::DISK);
    }


    //H'm DB-de, hem(saxta) diskde real afyl yaradir


    private function makeFile(User $user, ?Folder $folder = null, string $name = 'a.pdf'): File
    {
        $stored = Str::uuid() . '.pdf';
        $path = "users/{$user->id}/{$stored}";
        $this->disk->put($path, 'content');

        return File::factory()->for($user)->create([
            'folder_id' => $folder?->id,
            'original_name' => $name,
            'stored_name' => $stored,
            'path' => $path,
            'mime_type' => 'application/pdf',
            'extension' => 'pdf',
            'size' => 7,
        ]);
    }

    // ---------- Authentication ----------

    public function test_guest_cannot_access_file_manager(): void
    {
        $this->get(route('folders.index'))->assertRedirect(route('login'));
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }
    // ---------- 1) Başqasının faylını görə bilərmi? ----------


    public function test_user_cannot_view_or_download_another_users_file(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $file = $this->makeFile($owner);


        $this->actingAs($intruder)->get(route('files.show', $file))->assertForbidden();
        $this->actingAs($intruder)->get(route('files.download', $file))->assertForbidden();
        $this->actingAs($intruder)->patch(route('files.update', $file), ['name' => 'hack'])->assertForbidden();
        $this->actingAs($intruder)->delete(route('files.destroy', $file))->assertForbidden();

        $this->assertDatabaseHas('files', ['id' => $file->id]);
        $this->disk->assertExists($file->path);
    }

    public function test_user_cannot_access_another_users_folder(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $folder = Folder::factory()->for($owner)->create();
        $this->actingAs($intruder)->get(route('folders.show', $folder))->assertForbidden();
        $this->actingAs($intruder)->patch(route('folders.update', $folder), ['name' => 'Yeni ad'])->assertForbidden();
        $this->actingAs($intruder)->delete(route('folders.destroy', $folder))->assertForbidden();

        $this->assertDatabaseHas('folders', ['id' => $folder->id]);
    }


    // ---------- 2) Başqasının qovluğuna fayl yükləyə bilərmi? ----------

    public function test_user_cannot_upload_into_another_users_folder(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $folder = Folder::factory()->for($owner)->create();


        $this->actingAs($intruder)->post(route('files.store'), [
            'folder_id' => $folder->id,
            'files' => [UploadedFile::fake()->create('a.pdf', 100, 'application/pdf')],

        ])->assertSessionHasErrors('folder_id');

        $this->assertDatabaseCount('files', 0);
    }



    // ---------- 3) Olmayan faylı download etmək ----------

    public function test_downloading_missing_file_returns_404(): void
    {
        $user = User::factory()->create();


        //DB-de de yoxdur

        $this->actingAs($user)->get('/files/99999/download')->assertNotFound();

        //DB de var, diskde yoxdur(seeder fayllari kimi)

        $file = File::factory()->for($user)->create();
        $this->actingAs($user)->get(route('files.download', $file))->assertNotFound();
    }


    // ---------- Uğurlu upload / download ----------


    public function test_user_can_upload_to_root_and_download(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('files.store'), [
            'files' => [UploadedFile::fake()->create('report.pdf', 100, 'application/pdf')],
        ])->assertRedirect(route('folders.index'));

        $file = File::firstOrFail();
        $this->assertSame($user->id, $file->user_id);
        $this->assertNull($file->folder_id);
        $this->assertSame('report.pdf', $file->original_name);
        $this->assertNotSame('report.pdf', $file->stored_name);
        $this->disk->assertExists($file->path);

        $this->actingAs($user)->get(route('files.download', $file))->assertOk();
    }

    public function test_user_can_upload_multiple_files_into_own_folder(): void
    {
        $user = User::factory()->create();
        $folder = Folder::factory()->for($user)->create();


        $this->actingAs($user)->post(route('files.store'), [
            'folder_id' => $folder->id,
            'files' => [
                UploadedFile::fake()->create('a.pdf', 50, 'application/pdf'),
                UploadedFile::fake()->create('b.txt', 5, 'text/plain'),
                UploadedFile::fake()->create('c.png', 10, 'image/png'),
            ],
        ])->assertRedirect(route('folders.show', $folder));

        $this->assertSame(3, $folder->files()->count());
    }

    // ---------- 4) Böyük fayl ----------

    public function test_file_larger_than_10mb_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('files.store'), [
            'files' => [UploadedFile::fake()->create('big.pdf', 10241, 'application/pdf')],
        ])->assertSessionHasErrors('files.0');

        $this->assertDatabaseCount('files', 0);
    }



    // ---------- 5) İcazə verilməyən format ----------

    public function test_disallowed_format_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('files.store'), [
            'files' => [UploadedFile::fake()->create('virus.exe', 10, 'application/x-msdownload')],
        ])->assertSessionHasErrors('files.0');

        $this->assertDatabaseCount('files', 0);
    }

    public function test_more_than_five_files_is_rejected(): void
    {
        $user = User::factory()->create();

        $files = [];
        for ($i = 1; $i <= 6; $i++) {
            $files[] = UploadedFile::fake()->create("f{$i}.pdf", 10, 'application/pdf');
        }

        $this->actingAs($user)->post(route('files.store'), ['files' => $files])
            ->assertSessionHasErrors('files');

        $this->assertDatabaseCount('files', 0);
    }

    // ---------- 6) Qovluq silindikdə fayllar ----------

    public function test_deleting_folder_removes_nested_files_from_db_and_disk(): void
    {

        $user = User::factory()->create();
        $parent = Folder::factory()->for($user)->create();
        $child = Folder::factory()->for($user)->create(['parent_id' => $parent->id]);

        $fileInParent = $this->makeFile($user, $parent, 'p.pdf');
        $fileInChild = $this->makeFile($user, $child, 'c.pdf');
        $rootFile = $this->makeFile($user, null, 'root.pdf');

        $this->actingAs($user)->delete(route('folders.destroy', $parent))
            ->assertRedirect(route('folders.index'));

        $this->assertDatabaseMissing('folders', ['id' => $parent->id]);
        $this->assertDatabaseMissing('folders', ['id' => $child->id]);
        $this->assertDatabaseMissing('folders', ['id' => $fileInParent->id]);
        $this->assertDatabaseMissing('folders', ['id' => $fileInChild->id]);

        $this->disk->assertMissing($fileInParent->path);
        $this->disk->assertMissing($fileInChild->path);

        //Qovluqdan kenardaki fayla toxunulmamalidir

        $this->assertDatabaseHas('files', ['id' => $rootFile->id]);
        $this->disk->assertExists($rootFile->path);
    }


    // ---------- 7) DB-dən silinəndə disk ----------

    public function test_deleting_file_removes_it_from_disk(): void
    {
        $user = User::factory()->create();
        $file = $this->makeFile($user);

        $this->actingAs($user)->delete(route('files.destroy', $file))->assertRedirect();

        $this->assertDatabaseMissing('files', ['id' => $file->id]);
        $this->disk->assertMissing($file->path);
    }

    // ------------Raname, search ------------

  public function test_renaming_file_keeps_extension(): void
{

$this->withoutExceptionHandling();
    $user = User::factory()->create();
    $file = $this->makeFile($user, null, 'old.pdf');

    $response = $this->actingAs($user)
        ->patch(route('files.update', $file), ['name' => 'new-name']);

    dump($response->status(), session('errors')?->all());

    $this->assertSame('new-name.pdf', $file->fresh()->original_name);
}

    public function test_search_is_limited_to_current_folder(): void
    {

        $user = User::factory()->create();
        $folder = Folder::factory()->for($user)->create();

        $this->makeFile($user, null, 'root-report.pdf');
        $this->makeFile($user, $folder, 'inner-report.pdf');

        $this->actingAs($user)->get(route('folders.show', [$folder, 'search' => 'report']))
            ->assertOk()
            ->assertSee('inner-report.pdf')
            ->assertDontSee('root-report.pdf');
    }

    public function test_invalid_sort_value_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('folders.index', ['sort' => 'password']))
            ->assertSessionHasErrors('sort');
    }

    //--------------Dashboard ---------------

    public function test_dashboard_shows_only_own_stats(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->makeFile($user, null, 'mine.pdf');
        $this->makeFile($other, null, 'theirs.pdf');

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('mine.pdf')
            ->assertDontSee('theirs.pdf');
    }
}
