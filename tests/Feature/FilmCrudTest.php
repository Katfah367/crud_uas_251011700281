<?php

namespace Tests\Feature;

use App\Models\Film;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FilmCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_is_accessible_without_login(): void
    {
        Film::create([
            'id_film' => 'FLM-001',
            'gambar' => 'images/default-poster.svg',
            'judul' => 'Laskar Pelangi',
            'genre' => 'Drama',
            'sutradara' => 'Riri Riza',
            'tahun_rilis' => 2008,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Laskar Pelangi');
    }

    public function test_films_backend_requires_authentication(): void
    {
        $response = $this->get('/films');

        $response->assertRedirect('/login');
    }

    public function test_user_can_login_with_username_and_password(): void
    {
        User::create([
            'name' => 'Admin Test',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'password',
        ]);

        $response->assertRedirect('/films');
        $this->assertAuthenticated();
    }

    public function test_authenticated_user_can_perform_full_crud_and_pdf_export(): void
    {
        $user = User::create([
            'name' => 'Admin Test',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        $this->actingAs($user);

        // Validation error when judul is empty
        $invalidResponse = $this->post('/films', [
            'id_film' => 'FLM-099',
            'judul' => '',
            'genre' => 'Drama',
            'sutradara' => 'Sutradara Test',
            'tahun_rilis' => 2025,
        ]);
        $invalidResponse->assertSessionHasErrors(['judul']);

        // Create
        $createResponse = $this->post('/films', [
            'id_film' => 'FLM-099',
            'judul' => 'Film Uji Coba',
            'genre' => 'Drama',
            'sutradara' => 'Sutradara Test',
            'tahun_rilis' => 2025,
        ]);
        $createResponse->assertRedirect('/films');
        $this->assertDatabaseHas('films', ['id_film' => 'FLM-099', 'judul' => 'Film Uji Coba']);

        $film = Film::where('id_film', 'FLM-099')->firstOrFail();

        // Read (index & show)
        $this->get('/films')->assertStatus(200)->assertSee('Film Uji Coba');
        $this->get("/films/{$film->id}")->assertStatus(200)->assertSee('Film Uji Coba');

        // Update
        $updateResponse = $this->put("/films/{$film->id}", [
            'id_film' => 'FLM-099',
            'judul' => 'Film Uji Coba Diperbarui',
            'genre' => 'Aksi',
            'sutradara' => 'Sutradara Baru',
            'tahun_rilis' => 2026,
        ]);
        $updateResponse->assertRedirect('/films');
        $this->assertDatabaseHas('films', ['id' => $film->id, 'judul' => 'Film Uji Coba Diperbarui']);

        // Export PDF
        $pdfResponse = $this->get('/films/export-pdf');
        $pdfResponse->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));

        // Delete
        $deleteResponse = $this->delete("/films/{$film->id}");
        $deleteResponse->assertRedirect('/films');
        $this->assertDatabaseMissing('films', ['id' => $film->id]);
    }
}
