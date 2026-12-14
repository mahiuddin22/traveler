<?php

namespace Tests\Feature;

use App\Mail\BookingConfirmedMail;
use App\Mail\VerifyEmailMail;
use App\Models\Destination;
use App\Models\Package;
use App\Models\Promo;
use App\Models\TourEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AuthAndPromoApiTest extends TestCase
{
    use DatabaseTransactions;

    public function test_user_can_register_verify_email_and_fetch_and_update_me(): void
    {
        Mail::fake();

        $registerResponse = $this->postJson('/api/auth/register', [
            'name' => 'Sadia Islam',
            'email' => 'sadia.test@traveler.test',
            'password' => 'secret123',
            'phone' => '+8801711000099',
        ]);

        $registerResponse
            ->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.email', 'sadia.test@traveler.test')
            ->assertJsonPath('data.user.phone', '+8801711000099')
            ->assertJsonPath('data.requires_verification', true);

        Mail::assertSent(VerifyEmailMail::class, fn (VerifyEmailMail $mail) => $mail->hasTo('sadia.test@traveler.test'));

        $this->postJson('/api/auth/login', [
            'identifier' => 'sadia.test@traveler.test',
            'password' => 'secret123',
        ])->assertStatus(403)->assertJsonPath('data.requires_verification', true);

        $userId = $registerResponse->json('data.user.id');
        $verifyUrl = URL::temporarySignedRoute('verification.verify', now()->addHour(), [
            'id' => $userId,
            'hash' => sha1('sadia.test@traveler.test'),
        ]);

        $this->get($verifyUrl)->assertRedirect('/login?verified=1');

        $token = $this->postJson('/api/auth/login', [
            'identifier' => 'sadia.test@traveler.test',
            'password' => 'secret123',
        ])->assertOk()->json('data.token');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.name', 'Sadia Islam');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->patchJson('/api/auth/me', [
                'name' => 'Sadia Rahman',
                'phone' => '+8801811000088',
                'avatar_url' => 'https://example.com/avatar.png',
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.name', 'Sadia Rahman')
            ->assertJsonPath('data.user.phone', '+8801811000088')
            ->assertJsonPath('data.user.avatar_url', 'https://example.com/avatar.png');
    }

    public function test_fake_or_disposable_email_is_rejected_on_register(): void
    {
        $this->postJson('/api/auth/register', [
            'name' => 'Fake User',
            'email' => 'fakeuser@mailinator.com',
            'password' => 'secret123',
        ])->assertStatus(422)->assertJsonPath('success', false);

        $this->postJson('/api/auth/register', [
            'name' => 'Example User',
            'email' => 'test@example.com',
            'password' => 'secret123',
        ])->assertStatus(422)->assertJsonPath('success', false);
    }

    public function test_login_supports_username_for_admin_only_and_email_for_user(): void
    {
        $admin = User::create([
            'name' => 'Admin Two',
            'username' => 'admin_two',
            'email' => 'admin2@traveler.test',
            'password_hash' => 'adminpass123',
            'role' => User::ROLE_ADMIN,
        ]);

        $user = User::create([
            'name' => 'Regular User',
            'username' => 'regular_u',
            'email' => 'regular@traveler.test',
            'password_hash' => 'userpass123',
            'role' => User::ROLE_USER,
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        // Admin can login with username
        $this->postJson('/api/auth/login', [
            'identifier' => $admin->username,
            'password' => 'adminpass123',
        ])->assertOk()->assertJsonPath('success', true);

        // Regular user cannot login with username
        $this->postJson('/api/auth/login', [
            'identifier' => $user->username,
            'password' => 'userpass123',
        ])->assertStatus(403)->assertJsonPath('success', false);

        // Regular user can login with email
        $this->postJson('/api/auth/login', [
            'identifier' => $user->email,
            'password' => 'userpass123',
        ])->assertOk()->assertJsonPath('success', true);
    }

    public function test_google_auth_creates_or_links_user(): void
    {
        $response = $this->postJson('/api/auth/google', [
            'google_id' => 'google-uid-9991',
            'email' => 'google.traveler@traveler.test',
            'name' => 'Google Traveler',
            'avatar_url' => 'https://example.com/g-avatar.jpg',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.google_id', 'google-uid-9991')
            ->assertJsonPath('data.user.email', 'google.traveler@traveler.test');

        $this->assertDatabaseHas('users', [
            'email' => 'google.traveler@traveler.test',
            'google_id' => 'google-uid-9991',
            'password_hash' => null,
        ]);
    }

    public function test_admin_can_crud_promos_and_validate_for_target_user(): void
    {
        $admin = User::create([
            'name' => 'Promo Admin',
            'username' => 'promo_admin',
            'email' => 'promoadmin@traveler.test',
            'password_hash' => 'adminpass123',
            'role' => User::ROLE_ADMIN,
        ]);

        $targetUser = User::create([
            'name' => 'VIP User',
            'username' => 'vip_user',
            'email' => 'vip@traveler.test',
            'phone' => '+8801712345678',
            'password_hash' => 'userpass123',
            'role' => User::ROLE_USER,
        ]);
        $targetUser->forceFill(['email_verified_at' => now()])->save();

        $destination = Destination::create([
            'name' => 'Test Beach',
            'slug' => 'test-beach-' . uniqid(),
            'country' => 'Bangladesh',
        ]);

        $package = Package::create([
            'destination_id' => $destination->id,
            'title' => 'VIP Beach Trip',
            'slug' => 'vip-beach-trip-' . uniqid(),
            'duration_days' => 2,
            'price_per_person' => 5000,
            'max_travelers' => 10,
            'is_active' => true,
        ]);

        $adminToken = $this->postJson('/api/auth/login', [
            'identifier' => $admin->username,
            'password' => 'adminpass123',
        ])->json('data.token');

        $userToken = $this->postJson('/api/auth/login', [
            'identifier' => $targetUser->email,
            'password' => 'userpass123',
        ])->json('data.token');

        // Non-admin blocked from admin promos
        $this->withHeader('Authorization', 'Bearer ' . $userToken)
            ->getJson('/api/admin/promos')
            ->assertStatus(403)
            ->assertJsonPath('success', false);

        // Admin creates user-targeted promo
        $createRes = $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->postJson('/api/admin/promos', [
                'code' => 'vip500',
                'discount_type' => Promo::TYPE_FIXED_BDT,
                'discount_value' => 500,
                'target_user_id' => $targetUser->id,
                'package_id' => $package->id,
                'is_active' => true,
            ]);

        $createRes
            ->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.code', 'VIP500')
            ->assertJsonPath('data.target_user_id', $targetUser->id)
            ->assertJsonPath('data.target_user.phone', '+8801712345678');

        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->getJson('/api/admin/promos/options')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['success', 'message', 'data' => ['users', 'packages']]);

        $promoId = $createRes->json('data.id');

        // Guest cannot use target_user_id promo
        $this->postJson('/api/promos/validate', [
            'code' => 'VIP500',
            'package_id' => $package->id,
            'travelers_count' => 2,
        ])->assertStatus(422)->assertJsonPath('data.valid', false);

        // Target user can validate promo
        $this->withHeader('Authorization', 'Bearer ' . $userToken)
            ->postJson('/api/promos/validate', [
                'code' => 'VIP500',
                'package_id' => $package->id,
                'travelers_count' => 2,
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.valid', true)
            ->assertJsonPath('data.discount_amount', 500)
            ->assertJsonPath('data.final_total', 9500);

        // Admin updates and deletes promo
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->patchJson('/api/admin/promos/' . $promoId, ['discount_value' => 750])
            ->assertOk()
            ->assertJsonPath('data.discount_value', '750.00');

        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->deleteJson('/api/admin/promos/' . $promoId)
            ->assertOk()
            ->assertJsonPath('success', true);
    }

    public function test_dashboard_returns_overview_promos_and_bookings_with_booking_code(): void
    {
        $user = User::create([
            'name' => 'Dash Traveler',
            'username' => 'dash_traveler',
            'email' => 'dash@traveler.test',
            'password_hash' => 'userpass123',
            'role' => User::ROLE_USER,
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        $destination = Destination::create([
            'name' => 'Dash Hills',
            'slug' => 'dash-hills-' . uniqid(),
            'country' => 'Bangladesh',
        ]);

        $package = Package::create([
            'destination_id' => $destination->id,
            'title' => 'Dash Hill Escape',
            'slug' => 'dash-hill-' . uniqid(),
            'duration_days' => 2,
            'price_per_person' => 4000,
            'max_travelers' => 10,
            'is_active' => true,
        ]);

        $tourEvent = TourEvent::create([
            'package_id' => $package->id,
            'title' => 'Sajek Autumn Group Departure',
            'slug' => 'sajek-autumn-group',
            'starts_at' => now()->addDays(5),
            'ends_at' => now()->addDays(8),
            'total_seats' => 20,
            'price_per_person' => 4000,
            'status' => 'upcoming',
            'is_active' => true,
        ]);

        Promo::create([
            'code' => 'DASH500',
            'discount_type' => Promo::TYPE_FIXED_BDT,
            'discount_value' => 500,
            'target_user_id' => $user->id,
            'is_active' => true,
        ]);

        $token = $this->postJson('/api/auth/login', [
            'identifier' => $user->email,
            'password' => 'userpass123',
        ])->json('data.token');

        $bookingRes = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/bookings', [
                'package_id' => $package->id,
                'tour_event_id' => $tourEvent->id,
                'traveler_name' => $user->name,
                'travel_date' => now()->addDays(5)->toDateString(),
                'travelers_count' => 2,
                'promo_code' => 'DASH500',
                'agreed_terms' => true,
            ]);

        $bookingRes
            ->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.final_total', '7500.00');

        $bookingCode = $bookingRes->json('data.booking_code');
        $this->assertNotEmpty($bookingCode);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/dashboard')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.overview.total_trips', 1)
            ->assertJsonPath('data.overview.active_bookings', 1)
            ->assertJsonPath('data.bookings.0.booking_code', $bookingCode)
            ->assertJsonPath('data.bookings.0.tour_event.slug', $tourEvent->slug);
    }

    public function test_admin_can_access_admin_console_even_with_stale_user_session(): void
    {
        $tourist = User::create([
            'name' => 'Google Tourist',
            'username' => 'google_tourist',
            'email' => 'google.tourist@traveler.test',
            'password_hash' => null,
            'google_id' => 'google-uid-stale-1',
            'role' => User::ROLE_USER,
        ]);

        $admin = User::create([
            'name' => 'Test Admin',
            'username' => 'test_admin_web',
            'email' => 'test.admin.web@traveler.test',
            'password_hash' => 'adminpass123',
            'role' => User::ROLE_ADMIN,
        ]);

        $loginRes = $this->postJson('/api/auth/login', [
            'identifier' => $admin->email,
            'password' => 'adminpass123',
        ])->assertOk();

        $adminToken = $loginRes->json('data.token');

        // Simulate a stale Laravel session from an earlier Google tourist sign-in
        $this->actingAs($tourist)
            ->withUnencryptedCookie('traveler_auth_token', $adminToken)
            ->get('/admin')
            ->assertOk();

        $this->withUnencryptedCookie('traveler_auth_token', $adminToken)
            ->get('/admin/prebookings')
            ->assertOk();

        // A regular user's token cookie is still forbidden from /admin
        $touristToken = \App\Models\ApiToken::issueFor($tourist, 'google');
        $this->withUnencryptedCookie('traveler_auth_token', $touristToken)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_bkash_booking_prebooking_and_admin_settings(): void
    {
        $admin = User::create([
            'name' => 'Settings Admin',
            'username' => 'settings_admin_bkash',
            'email' => 'settings.admin.bkash@traveler.test',
            'password_hash' => 'adminpass123',
            'role' => User::ROLE_ADMIN,
        ]);

        $adminToken = $this->postJson('/api/auth/login', [
            'identifier' => $admin->email,
            'password' => 'adminpass123',
        ])->json('data.token');

        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->getJson('/api/admin/settings')
            ->assertOk()
            ->assertJsonStructure(['data' => [
                'bkash_sandbox',
                'bkash_username',
                'bkash_password',
                'bkash_app_key',
                'bkash_app_secret',
            ]]);

        $destination = Destination::create([
            'name' => 'Sundarbans',
            'slug' => 'sundarbans-bkash-test',
            'region' => 'Khulna',
            'is_featured' => false,
        ]);

        $package = Package::create([
            'destination_id' => $destination->id,
            'title' => 'Sundarbans Cruise',
            'slug' => 'sundarbans-cruise-bkash-test',
            'duration_days' => 2,
            'price_per_person' => 3500,
            'max_group_size' => 20,
            'is_active' => true,
        ]);

        $tourEvent = TourEvent::create([
            'package_id' => $package->id,
            'title' => 'Sundarbans Batch',
            'slug' => 'sundarbans-batch-bkash-test',
            'starts_at' => now()->addDays(4),
            'ends_at' => now()->addDays(6),
            'price_per_person' => 3500,
            'total_seats' => 20,
            'is_active' => true,
            'status' => 'upcoming',
        ]);

        $tourist = User::create([
            'name' => 'Bkash User',
            'username' => 'bkash_user_test',
            'email' => 'bkash.user@traveler.test',
            'password_hash' => 'userpass123',
            'role' => User::ROLE_USER,
        ]);
        $tourist->forceFill(['email_verified_at' => now()])->save();

        $touristToken = $this->postJson('/api/auth/login', [
            'identifier' => $tourist->email,
            'password' => 'userpass123',
        ])->assertOk()->json('data.token');

        $bookingRes = $this->withHeader('Authorization', 'Bearer ' . $touristToken)
            ->postJson('/api/bookings', [
            'package_id' => $package->id,
            'tour_event_id' => $tourEvent->id,
            'traveler_name' => 'Bkash Traveler',
            'traveler_phone' => '01770618575',
            'travel_date' => now()->addDays(4)->toDateString(),
            'travelers_count' => 2,
            'payment_method' => 'bkash',
            'agreed_terms' => true,
        ])->assertStatus(201)
            ->assertJsonPath('data.payment_method', 'bkash')
            ->assertJsonPath('data.payment_status', 'pending_gateway');

        $bookingId = $bookingRes->json('data.id');
        $this->assertStringContainsString('/payment/bkash/checkout', (string) $bookingRes->json('data.payment_url'));

        Mail::fake();

        $this->post('/payment/bkash/success?type=booking&id=' . $bookingId)
            ->assertRedirect('/dashboard?payment=success');

        $this->assertDatabaseHas('bookings', [
            'id' => $bookingId,
            'payment_method' => 'bkash',
            'payment_status' => 'paid',
            'status' => 'confirmed',
        ]);

        Mail::assertSent(BookingConfirmedMail::class, fn (BookingConfirmedMail $mail) => $mail->booking->id === $bookingId);

        $prebookRes = $this->postJson('/api/prebookings', [
            'package_id' => $package->id,
            'traveler_name' => 'Bkash Prebooker',
            'traveler_phone' => '01770618575',
            'travelers_count' => 1,
            'payment_method' => 'bkash',
        ])->assertStatus(201)
            ->assertJsonPath('data.payment_method', 'bkash')
            ->assertJsonPath('data.payment_status', 'pending_gateway');

        $this->assertStringContainsString('/payment/bkash/checkout', (string) $prebookRes->json('data.payment_url'));
    }

    public function test_guest_cannot_book_event_without_login(): void
    {
        $destination = Destination::create([
            'name' => 'Bandarban',
            'slug' => 'bandarban-guest-test',
            'region' => 'Chittagong',
            'is_featured' => false,
        ]);

        $package = Package::create([
            'destination_id' => $destination->id,
            'title' => 'Bandarban Trek',
            'slug' => 'bandarban-trek-guest-test',
            'duration_days' => 2,
            'price_per_person' => 3000,
            'max_group_size' => 15,
            'is_active' => true,
        ]);

        $tourEvent = TourEvent::create([
            'package_id' => $package->id,
            'title' => 'Bandarban Batch',
            'slug' => 'bandarban-batch-guest-test',
            'starts_at' => now()->addDays(4),
            'ends_at' => now()->addDays(6),
            'price_per_person' => 3000,
            'total_seats' => 15,
            'is_active' => true,
            'status' => 'upcoming',
        ]);

        $this->postJson('/api/bookings', [
            'package_id' => $package->id,
            'tour_event_id' => $tourEvent->id,
            'traveler_name' => 'Guest Traveler',
            'travel_date' => now()->addDays(4)->toDateString(),
            'travelers_count' => 1,
            'payment_method' => 'cash',
            'agreed_terms' => true,
        ])->assertStatus(401);
    }

    public function test_admin_can_toggle_demo_login_visibility_on_login_page(): void
    {
        $admin = User::create([
            'name' => 'Demo Toggle Admin',
            'username' => 'demo_toggle_admin',
            'email' => 'demo.toggle@traveler.test',
            'password_hash' => 'adminpass123',
            'role' => User::ROLE_ADMIN,
        ]);

        $adminToken = $this->postJson('/api/auth/login', [
            'identifier' => $admin->email,
            'password' => 'adminpass123',
        ])->assertOk()->json('data.token');

        $this->get('/login')->assertOk()->assertSee('One-Click Demo Access');

        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->postJson('/api/admin/settings', ['show_demo_login' => '0'])
            ->assertOk()
            ->assertJsonPath('data.show_demo_login', '0');

        $this->get('/login')->assertOk()->assertDontSee('One-Click Demo Access');

        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->postJson('/api/admin/settings', ['show_demo_login' => '1'])
            ->assertOk()
            ->assertJsonPath('data.show_demo_login', '1');

        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->postJson('/api/admin/settings', [
                'airplane_vehicle' => 'ship',
                'airplane_count' => '3',
                'airplane_wing_dot_enabled' => '1',
                'airplane_wing_dot_color' => '#ef4444',
                'airplane_accent_color' => '#1e293b',
            ])
            ->assertOk()
            ->assertJsonPath('data.airplane_vehicle', 'ship')
            ->assertJsonPath('data.airplane_count', '3')
            ->assertJsonPath('data.airplane_wing_dot_enabled', '1')
            ->assertJsonPath('data.airplane_wing_dot_color', '#ef4444')
            ->assertJsonPath('data.airplane_accent_color', '#1e293b');

        $this->get('/')->assertOk()->assertSee('fill="#ef4444"', false);
    }

    public function test_frontpanel_site_data_and_v1_events_endpoints(): void
    {
        $this->getJson('/api/site-data')
            ->assertOk()
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'settings',
                    'limited_offers',
                    'notices',
                    'destinations',
                    'packages',
                    'tour_events',
                    'reviews',
                    'gallery',
                ],
            ]);

        $this->getJson('/api/v1/events')->assertOk()->assertJsonPath('success', true);
        $this->getJson('/api/v1/gallery')->assertOk()->assertJsonPath('success', true);
    }
}
