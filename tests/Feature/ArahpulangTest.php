<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArahpulangTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_home_page_renders_editorial_sections_and_seeded_content(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('ARAHPULANG');
        $response->assertSee('AROMA YANG');
        $response->assertSee('Kopi Susu Arahpulang');
        $response->assertSee('Nadia Kusuma');
        $response->assertSee('RUANG SINGGAH KEMANG');
    }

    public function test_menu_filter_and_tasting_notes_detail_endpoints_work(): void
    {
        $filter = $this->getJson('/menu?category=manual-brew');
        $filter->assertStatus(200)
            ->assertJsonFragment(['slug' => 'v60-gayo-wine'])
            ->assertJsonMissing(['slug' => 'uji-matcha-hening']);

        $detail = $this->getJson('/menu/kopi-susu-arahpulang');
        $detail->assertStatus(200)
            ->assertJsonPath('item.name', 'Kopi Susu Arahpulang')
            ->assertJsonPath('item.formatted_price', 'Rp28.000');
    }

    public function test_session_cart_add_update_and_checkout_flow(): void
    {
        $item = MenuItem::where('slug', 'kopi-susu-arahpulang')->firstOrFail();

        $add = $this->postJson('/cart/add', [
            'menu_item_id' => $item->id,
            'quantity' => 2,
            'service_type' => 'takeaway',
        ]);

        $add->assertStatus(200)
            ->assertJsonPath('cart.count', 2)
            ->assertJsonPath('cart.subtotal', 56000)
            ->assertJsonPath('cart.service_type', 'takeaway');

        $checkout = $this->postJson('/cart/checkout', [
            'customer_name' => 'Bagas',
            'service_type' => 'takeaway',
            'order_note' => 'Less ice',
        ]);

        $checkout->assertStatus(200)
            ->assertJsonPath('order.customer_name', 'Bagas')
            ->assertJsonPath('order.subtotal', 'Rp56.000')
            ->assertJsonPath('cart.count', 0);
    }

    public function test_reservation_validation_and_persistence(): void
    {
        $invalid = $this->post('/reservasi', [
            'guest_name' => '',
            'phone_or_email' => '',
        ]);

        $invalid->assertSessionHasErrors(['guest_name', 'phone_or_email', 'visit_date', 'visit_time', 'guest_count', 'seating_area']);

        $valid = $this->post('/reservasi', [
            'guest_name' => 'Tania Wijaya',
            'phone_or_email' => '081299988877',
            'visit_date' => now('Asia/Jakarta')->addDay()->toDateString(),
            'visit_time' => '18:30',
            'guest_count' => 3,
            'seating_area' => 'Slow Bar Counter',
            'notes' => 'Dekat stopkontak',
        ]);

        $valid->assertRedirect('/#reservasi');
        $valid->assertSessionHas('reservation_success');

        $this->assertDatabaseHas('reservations', [
            'guest_name' => 'Tania Wijaya',
            'seating_area' => 'Slow Bar Counter',
            'guest_count' => 3,
            'status' => 'confirmed',
        ]);
    }
}
