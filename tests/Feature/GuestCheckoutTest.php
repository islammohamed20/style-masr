<?php

namespace Tests\Feature;

use App\Mail\OtpMail;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\OtpCode;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class GuestCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private const EMAIL = 'mona@example.com';

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        $this->mock(\App\Services\WhatsAppService::class)->shouldIgnoreMissing([]);
    }

    private function product(string $sku = 'dress'): Product
    {
        $category = Category::firstOrCreate(['slug' => 'c'], ['name_ar' => 'ف', 'name_en' => 'C', 'is_active' => true]);

        return Product::firstOrCreate(['sku' => $sku], [
            'name_ar' => $sku, 'name_en' => $sku, 'slug' => $sku, 'price' => 300, 'category_id' => $category->id,
            'stock_quantity' => 10, 'is_active' => true, 'status' => 'published',
        ]);
    }

    private function details(array $extra = []): array
    {
        return $extra + [
            'email' => self::EMAIL, 'first_name' => 'Mona', 'last_name' => 'Ali', 'phone' => '01000000000',
            'governorate' => 'القاهرة', 'city' => 'x', 'area' => 'y', 'street_address' => 'z', 'payment_method' => 'cod',
        ];
    }

    private function fillCart(): void
    {
        $this->post('/cart/add', ['product_id' => $this->product()->id, 'quantity' => 1]);
    }

    private function requestCode(array $extra = []): string
    {
        $this->post('/checkout', $this->details($extra))->assertRedirect('/checkout/verify');

        return OtpCode::where('type', 'checkout')->where('used', false)->latest('id')->value('code');
    }

    private function checkout(): TestResponse
    {
        $this->fillCart();

        return $this->post('/checkout/verify', ['code' => $this->requestCode()]);
    }

    private function wrong(string $code): string
    {
        return $code === '111111' ? '222222' : '111111';
    }

    public function test_guest_orders_with_an_email_code_and_no_password(): void
    {
        $this->fillCart();
        $this->get('/checkout')->assertOk()->assertSee('checkout-email');
        $code = $this->requestCode(['email' => ' Mona@Example.com ']);

        $this->assertSame(0, Order::count());
        $this->assertGuest();
        Mail::assertSent(OtpMail::class, fn ($m) => $m->hasTo(self::EMAIL) && str_contains($m->render(), $code));
        $this->get('/checkout/verify')->assertOk()->assertSee(self::EMAIL);

        $response = $this->post('/checkout/verify', ['code' => $code]);

        $user = User::sole();
        $order = Order::sole();
        $response->assertRedirect(route('checkout.success', $order));
        $this->assertAuthenticatedAs($user);
        $this->assertSame([self::EMAIL, false], [$user->email, $user->has_password]);
        $this->assertNotNull($user->email_verified_at);
        $this->assertSame($user->id, $order->user_id);
        $this->assertEquals(380, $order->total);
        $this->assertSame(0, Cart::count());
        $this->get(route('checkout.success', $order))->assertOk()->assertDontSee('new-password');
    }

    public function test_wrong_code_places_no_order_and_guesses_are_limited(): void
    {
        $this->fillCart();
        $code = $this->requestCode();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/checkout/verify', ['code' => $this->wrong($code)])->assertSessionHasErrors('code');
        }
        // Even the right code is refused now, also from a new session.
        $this->post('/checkout/verify', ['code' => $code])->assertSessionHasErrors('code');
        $this->flushSession();
        $this->fillCart();
        $this->post('/checkout/verify', ['code' => $this->requestCode()])->assertSessionHasErrors('code');

        $this->assertSame(0, Order::count());
        $this->assertSame(0, User::count());
        $this->assertGuest();
    }

    public function test_codes_per_email_are_limited(): void
    {
        $this->fillCart();
        for ($i = 0; $i < 4; $i++) {
            $this->requestCode();
        }
        $this->post('/checkout', $this->details())->assertSessionHasErrors('email');
    }

    public function test_password_is_suggested_from_the_second_order_and_can_be_set(): void
    {
        $this->checkout();
        $this->post('/logout');
        $this->checkout();

        $user = User::sole();
        $this->assertSame(2, $user->orders()->count());
        $this->get(route('checkout.success', Order::latest('id')->first()))->assertOk()->assertSee('new-password');

        $this->put('/password', ['password' => 'Passw0rd!x', 'password_confirmation' => 'Passw0rd!x'])->assertSessionHasNoErrors();
        $user->refresh();
        $this->assertTrue($user->has_password);
        $this->assertTrue(Hash::check('Passw0rd!x', $user->password));
        $this->assertFalse($user->shouldSuggestPassword());

        // From now on the current password is required again.
        $this->put('/password', ['password' => 'Other0ne!x', 'password_confirmation' => 'Other0ne!x'])
            ->assertSessionHasErrorsIn('updatePassword', 'current_password');
    }

    public function test_existing_customer_keeps_the_password_and_the_older_cart_stays_out_of_the_order(): void
    {
        $user = User::factory()->create(['email' => self::EMAIL]);
        $old = Cart::create(['user_id' => $user->id, 'subtotal' => 900, 'total' => 900]);
        $old->items()->create(['product_id' => $this->product('old')->id, 'quantity' => 3, 'price' => 300, 'subtotal' => 900]);

        $this->checkout();

        $this->assertAuthenticatedAs($user);
        $this->assertSame([$this->product()->id], Order::sole()->items()->pluck('product_id')->all());
        $this->assertSame(1, $old->items()->count());
        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_password_set_by_someone_who_never_confirmed_the_email_stops_working(): void
    {
        $user = User::factory()->unverified()->create(['email' => self::EMAIL]);

        $this->checkout();

        $user->refresh();
        $this->assertSame($user->id, Order::sole()->user_id);
        $this->assertFalse(Hash::check('password', $user->password));
        $this->assertFalse($user->has_password);
    }

    public function test_customer_who_confirmed_the_email_at_sign_up_keeps_the_password(): void
    {
        $user = User::factory()->unverified()->create(['email' => self::EMAIL]);
        OtpCode::create(['email' => self::EMAIL, 'code' => '1', 'type' => 'registration', 'expires_at' => now(), 'used' => true]);

        $this->checkout();

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_admin_cannot_sign_in_through_checkout(): void
    {
        User::factory()->create(['email' => self::EMAIL, 'is_admin' => true]);

        $this->checkout()->assertRedirect('/checkout')->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertSame(0, Order::count());
    }

    public function test_changing_the_cart_after_the_code_was_sent_asks_for_a_new_review(): void
    {
        $this->fillCart();
        $code = $this->requestCode();
        $this->fillCart();

        $this->post('/checkout/verify', ['code' => $code])->assertRedirect('/checkout');
        $this->assertSame(0, Order::count());
        $this->get('/checkout')->assertOk()->assertSee('Mona');
    }

    public function test_signed_in_customer_orders_without_a_code(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $this->fillCart();

        $this->post('/checkout', $this->details())->assertRedirect(route('checkout.success', Order::sole()));
        $this->assertSame($user->id, Order::sole()->user_id);
        Mail::assertNothingSent();
    }

    public function test_signing_in_from_checkout_returns_to_checkout(): void
    {
        $this->fillCart();
        $this->get('/checkout/sign-in')->assertRedirect('/login')->assertSessionHas('url.intended', route('checkout.index'));
    }
}
