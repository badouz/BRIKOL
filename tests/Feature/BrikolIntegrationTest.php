<?php

namespace Tests\Feature;

use App\Models\Artisan;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrikolIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_public_categories_show_only_active_categories(): void
    {
        $active = Category::create([
            'name_fr' => 'Plomberie',
            'name_ar' => 'السباكة',
            'slug' => 'plomberie',
            'icon' => '🔧',
            'display_order' => 1,
            'active' => true,
        ]);

        $inactive = Category::create([
            'name_fr' => 'Climatisation',
            'name_ar' => 'التكييف',
            'slug' => 'climatisation',
            'icon' => '❄️',
            'display_order' => 2,
            'active' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Le bon artisan.')
            ->assertSee('Plomberie')
            ->assertDontSee('Climatisation');

        $this->get('/categories')
            ->assertOk()
            ->assertSee('Plomberie')
            ->assertDontSee('Climatisation');

        $this->get('/categories/'.$active->id)->assertOk()->assertSee('Plomberie');
        $this->get('/categories/'.$inactive->id)->assertNotFound();
    }

    public function test_auth_and_admin_category_crud_and_toggle(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);
        $client = User::factory()->create(['role' => User::ROLE_CLIENT]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->get('/connexion')->assertOk();
        $this->get('/inscription')->assertOk();

        $this->actingAs($user)->get('/espace-utilisateur')->assertOk();
        $this->actingAs($client)->get('/espace-utilisateur')->assertOk();
        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/admin/categories')->assertForbidden();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Gérer les catégories');
        $this->actingAs($admin)->get('/admin/categories')->assertOk();

        $this->actingAs($admin)->post('/admin/categories', [
            'name_fr' => 'Électricité',
            'name_ar' => 'الكهرباء',
            'icon' => '⚡',
            'display_order' => 1,
            'active' => '1',
        ])->assertRedirect('/admin/categories');

        $category = Category::where('slug', 'electricite')->firstOrFail();
        $this->assertTrue($category->active);

        $this->actingAs($admin)
            ->post('/admin/categories/'.$category->id.'/toggle')
            ->assertRedirect();
        $this->assertFalse($category->fresh()->active);

        $this->actingAs($admin)->put('/admin/categories/'.$category->id, [
            'name_fr' => 'Électricité Bâtiment',
            'name_ar' => 'الكهرباء',
            'slug' => 'electricite-batiment',
            'icon' => '⚡',
            'display_order' => 2,
            'active' => '1',
        ])->assertRedirect('/admin/categories');

        $this->assertSame('Électricité Bâtiment', $category->fresh()->name_fr);

        $this->actingAs($admin)
            ->delete('/admin/categories/'.$category->id)
            ->assertRedirect('/admin/categories');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_shared_artisan_reviews_relationship_and_approved_scope(): void
    {
        $client = User::factory()->create(['role' => User::ROLE_CLIENT]);
        $approvedUser = User::factory()->create(['role' => User::ROLE_ARTISAN]);
        $pendingUser = User::factory()->create(['role' => User::ROLE_ARTISAN]);

        $approvedArtisan = Artisan::create([
            'user_id' => $approvedUser->id,
            'metier' => 'Plombier',
            'experience' => 5,
            'validation_status' => Artisan::STATUS_APPROVED,
            'verified' => true,
            'average_rating' => 5.0,
            'whatsapp_number' => '0600000010',
        ]);

        Artisan::create([
            'user_id' => $pendingUser->id,
            'metier' => 'Peintre',
            'experience' => 2,
            'validation_status' => Artisan::STATUS_PENDING,
            'verified' => false,
            'average_rating' => 0,
            'whatsapp_number' => '0600000011',
        ]);

        $booking = Booking::create([
            'client_id' => $client->id,
            'artisan_id' => $approvedArtisan->id,
            'description' => 'Fuite robinet',
            'address' => 'Hay Al Amal',
            'scheduled_date' => now()->addDay()->toDateString(),
            'status' => Booking::STATUS_COMPLETED,
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'rating' => 5,
            'comment' => 'Travail propre',
            'moderation_status' => Review::MODERATION_PUBLISHED,
        ]);

        $this->assertCount(1, Artisan::approved()->get());
        $this->assertCount(1, $approvedArtisan->reviews()->published()->get());
    }
}
