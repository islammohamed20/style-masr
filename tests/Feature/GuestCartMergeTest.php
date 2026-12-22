<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;

class GuestCartMergeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // No real OTP mail; any code is accepted.
        $this->mock(OtpService::class, function (MockInterface $mock) {
            $mock->shouldReceive('generateForEmail')->andReturn('123456');
            $mock->shouldReceive('verifyForEmail')->andReturn(true);
        });
    }

    private function product(string $sku, float $price = 100): Product
    {
        $category = Category::firstOrCreate(['slug' => 'c'], ['name_ar' => 'ف', 'name_en' => 'C', 'is_active' => true]);

        return Product::create([
            'name_ar' => $sku, 'name_en' => $sku, 'slug' => $sku, 'sku' => $sku, 'price' => $price,
            'category_id' => $category->id, 'stock_quantity' => 10, 'is_active' => true, 'status' => 'published',
        ]);
    }

    private function addToCart(Product $product, int $quantity = 1): void
    {
        $this->post('/cart/add', ['product_id' => $product->id, 'quantity' => $quantity])->assertSessionHasNoErrors();
    }

    private function passwordStep(User $user): void
    {
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('login.email.verify', ['email' => $user->email]));
    }

    private function signIn(User $user): \Illuminate\Testing\TestResponse
    {
        $this->passwordStep($user);

        return $this->post('/login/email/verify', ['email' => $user->email, 'otp' => '123456']);
    }

    public function test_guest_cart_follows_the_customer_to_checkout(): void
    {
        $user = User::factory()->create();
        $this->addToCart($this->product('a'), 2);

        $this->get('/checkout/sign-in')->assertRedirect('/login');
        $this->signIn($user)->assertRedirect('/checkout');
        $this->get('/checkout')->assertOk();

        $cart = Cart::sole();
        $this->assertSame($user->id, $cart->user_id);
        $this->assertNull($cart->session_id);
        $this->assertEquals(200, $cart->total);
        $this->getJson('/api/counts')->assertJson(['cart_count' => 2]);
    }

    public function test_guest_items_are_added_to_an_existing_account_cart(): void
    {
        $user = User::factory()->create();
        [$a, $b] = [$this->product('a'), $this->product('b', 50)];

        $cart = Cart::create(['user_id' => $user->id, 'subtotal' => 100, 'total' => 100]);
        $cart->items()->create(['product_id' => $a->id, 'quantity' => 1, 'price' => 100, 'subtotal' => 100]);
        $coupon = Coupon::create(['code' => 'TEN', 'name_ar' => 'x', 'name_en' => 'x', 'type' => 'percentage', 'value' => 10, 'is_active' => true]);

        $this->addToCart($a, 2);
        $this->addToCart($b);
        $this->postJson('/cart/coupon', ['code' => 'TEN'])->assertJson(['success' => true]);
        $this->signIn($user);
        $this->get('/cart')->assertOk();
        $this->get('/cart')->assertOk(); // must not merge twice

        $cart = Cart::sole();
        $this->assertSame([$a->id => 3, $b->id => 1], $cart->items()->orderBy('product_id')->pluck('quantity', 'product_id')->all());
        $this->assertSame($coupon->id, $cart->coupon_id);
        $this->assertEquals(350, $cart->subtotal);
        $this->assertEquals(315, $cart->total);
    }

    public function test_shein_items_match_on_item_colour_and_size(): void
    {
        $user = User::factory()->create();
        $item = ['is_shein' => true, 'shein_item_id' => '9', 'shein_name' => 'x', 'shein_size' => 'M', 'quantity' => 1, 'price' => 10, 'subtotal' => 10];
        Cart::create(['user_id' => $user->id])->items()->create($item);
        $guest = Cart::create(['session_id' => 'guest']);
        $guest->items()->create($item);
        $guest->items()->create(['shein_size' => 'L'] + $item);

        $this->actingAs($user)->withSession(['guest_cart_id' => $guest->id])->getJson('/api/counts')
            ->assertJson(['cart_count' => 3]);

        $this->assertSame(['L' => 1, 'M' => 2], Cart::sole()->items()->orderBy('shein_size')->pluck('quantity', 'shein_size')->all());
    }

    public function test_cart_stays_with_the_guest_until_the_otp_is_confirmed(): void
    {
        $user = User::factory()->create();
        $this->addToCart($this->product('a'));

        $this->passwordStep($user);

        $this->getJson('/api/counts')->assertJson(['cart_count' => 1]);
        $this->assertNull(Cart::sole()->user_id);
    }

    public function test_a_new_customer_keeps_the_cart_after_registering(): void
    {
        $this->addToCart($this->product('a'));

        $this->post('/register', [
            'name' => 'New', 'email' => 'new@example.com', 'password' => 'Passw0rd!x', 'password_confirmation' => 'Passw0rd!x',
        ])->assertSessionHasNoErrors();
        $this->post('/register/email/verify', ['email' => 'new@example.com', 'otp' => '123456']);
        $this->get('/checkout')->assertOk();

        $this->assertSame(User::where('email', 'new@example.com')->value('id'), Cart::sole()->user_id);
    }

    public function test_a_guest_never_sees_another_guests_cart(): void
    {
        Cart::create(['session_id' => 'someone-else'])->items()
            ->create(['product_id' => $this->product('a')->id, 'quantity' => 5, 'price' => 100, 'subtotal' => 500]);

        $this->getJson('/api/counts')->assertJson(['cart_count' => 0]);
    }

    public function test_checkout_without_a_cart_goes_back_to_the_cart_page(): void
    {
        $this->actingAs(User::factory()->create())->get('/checkout')->assertRedirect('/cart');
    }
}
