<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Services\Payment\PaymentService;
use App\Services\Payment\PaymobService;
use App\Services\WhatsAppService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentMethodsTest extends TestCase
{
    use RefreshDatabase;

    private const KEYS = ['api_key' => 'k', 'integration_id' => '5', 'iframe_id' => '6', 'hmac_secret' => 's', 'live' => true];

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        $this->withoutVite();
        $this->mock(WhatsAppService::class)->shouldIgnoreMissing([]);
        config(['services.paymob' => ['api_key' => '', 'integration_id' => '', 'iframe_id' => '', 'hmac_secret' => '', 'live' => false]]);
        config(['services.fawry' => ['merchant_code' => '', 'security_key' => '', 'live' => false]]);
    }

    private function methods(): array
    {
        // Gateways read their keys when they are created.
        $this->app->forgetInstance(PaymentService::class);

        return app(PaymentService::class)->availableMethods();
    }

    private function enablePaymob(array $keys = []): void
    {
        config(['services.paymob' => $keys + self::KEYS]);
        Setting::set('payment_paymob_enabled', '1');
    }

    private function fakePaymob(array $transaction = []): void
    {
        Http::fake([
            '*/auth/tokens' => Http::response(['token' => 't'], 201),
            '*/acceptance/transactions/*' => Http::response($transaction),
            '*/ecommerce/orders' => Http::response(['id' => 77], 201),
            '*/acceptance/payment_keys' => Http::response(['token' => 'pk'], 201),
        ]);
    }

    private function order(array $extra = []): Order
    {
        return Order::create($extra + [
            'order_number' => 'ORD-1', 'user_id' => User::factory()->create()->id, 'first_name' => 'M', 'last_name' => 'A',
            'phone' => '0100', 'governorate' => 'القاهرة', 'city' => 'x', 'area' => 'y', 'street_address' => 'z',
            'subtotal' => 300, 'total' => 380, 'status' => 'pending', 'payment_method' => 'paymob', 'payment_status' => 'pending',
        ]);
    }

    private function transaction(array $extra = []): array
    {
        return array_replace_recursive([
            'id' => 9, 'amount_cents' => 38000, 'currency' => 'EGP', 'success' => true, 'pending' => false,
            'is_auth' => false, 'is_voided' => false, 'is_refunded' => false, 'order' => ['id' => 77, 'merchant_order_id' => 'ORD-1'],
        ], $extra);
    }

    /** Signs a server callback the way Paymob documents it. */
    private function signed(array $obj, string $secret = 's'): array
    {
        $text = '';
        foreach (['amount_cents', 'created_at', 'currency', 'error_occured', 'has_parent_transaction', 'id', 'integration_id',
            'is_3d_secure', 'is_auth', 'is_capture', 'is_refunded', 'is_standalone_payment', 'is_voided', 'order.id', 'owner',
            'pending', 'source_data.pan', 'source_data.sub_type', 'source_data.type', 'success'] as $key) {
            $value = data_get($obj, $key);
            $text .= is_bool($value) ? ($value ? 'true' : 'false') : $value;
        }

        return [hash_hmac('sha512', $text, $secret), $text];
    }

    private function buyer(): User
    {
        $user = User::factory()->create();
        $category = Category::create(['slug' => 'c', 'name_ar' => 'ف', 'name_en' => 'C', 'is_active' => true]);
        $product = Product::create(['sku' => 'd', 'name_ar' => 'd', 'name_en' => 'd', 'slug' => 'd', 'price' => 300,
            'category_id' => $category->id, 'stock_quantity' => 10, 'is_active' => true, 'status' => 'published']);
        $this->actingAs($user)->post('/cart/add', ['product_id' => $product->id, 'quantity' => 1]);

        return $user;
    }

    private function checkout(string $method)
    {
        return $this->post('/checkout', ['first_name' => 'M', 'last_name' => 'A', 'phone' => '0100', 'governorate' => 'القاهرة',
            'city' => 'x', 'area' => 'y', 'street_address' => 'z', 'payment_method' => $method]);
    }

    public function test_only_cash_is_offered_without_gateway_keys_even_when_switched_on(): void
    {
        Setting::set('payment_paymob_enabled', '1');
        Setting::set('payment_fawry_enabled', '1');
        $this->assertSame(['cod'], $this->methods());

        $this->buyer();
        $this->get('/checkout')->assertOk()->assertSee(__('messages.ui.pay_cod_desc'))
            ->assertDontSee(__('messages.ui.pay_paymob_desc'))->assertDontSee(__('messages.ui.pay_fawry_desc'));

        foreach (['paymob', 'fawry', 'card', 'x'] as $method) {
            $this->checkout($method)->assertSessionHasErrors('payment_method');
        }
        $this->assertSame(0, Order::count());
        $this->checkout('cod')->assertRedirect(route('checkout.success', Order::sole()));
    }

    public function test_paymob_appears_only_when_switched_on_live_and_answering(): void
    {
        config(['services.paymob' => self::KEYS]);
        $this->assertSame(['cod'], $this->methods(), 'switched off');

        $this->enablePaymob(['live' => false]);
        $this->fakePaymob();
        $this->assertSame(['cod'], $this->methods(), 'test mode');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->assertSame(['cod', 'paymob'], $this->methods(), 'an admin can try test mode');
        auth()->logout();

        $this->enablePaymob();
        $this->assertSame(['cod', 'paymob'], $this->methods());
    }

    public function test_paymob_is_hidden_when_it_refuses_the_key(): void
    {
        $this->enablePaymob();
        Http::fake(['*' => Http::response(['detail' => 'incorrect credentials'], 401)]);
        $this->assertSame(['cod'], $this->methods());
    }

    public function test_cash_can_be_switched_off_and_is_then_not_mentioned(): void
    {
        Setting::set('payment_cod_enabled', '0');
        $this->assertSame([], $this->methods());
        $this->get('/')->assertOk()->assertDontSee(__('messages.ui.cod'));
        $this->buyer();
        $this->get('/checkout')->assertOk()->assertSee(__('messages.ui.pay_none'));
        $this->checkout('cod')->assertSessionHasErrors('payment_method');
    }

    public function test_admin_switch_works_at_once_and_explains_hidden_methods(): void
    {
        $this->assertSame(['cod'], $this->methods());
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get(route('control-style.settings.index'))->assertOk()->assertSee('مفاتيح Paymob')->assertSee('مش مكتمل')->assertDontSee('InstaPay');
        $this->put(route('control-style.settings.update'), ['payment_cod_enabled' => '0'])->assertSessionHasNoErrors();
        $this->assertSame([], $this->methods());
    }

    public function test_paying_by_card_goes_to_paymob(): void
    {
        $this->enablePaymob();
        $this->fakePaymob();
        $this->buyer();
        $this->checkout('paymob')->assertRedirect('https://accept.paymob.com/api/acceptance/iframes/6?payment_token=pk');
    }

    public function test_order_says_nothing_was_charged_when_paymob_fails_midway(): void
    {
        $this->enablePaymob();
        Http::fake(['*/auth/tokens' => Http::response(['token' => 't']), '*' => Http::response([], 500)]);
        $this->buyer();
        $this->checkout('paymob')->assertRedirect(route('checkout.success', $order = Order::sole()));
        $this->assertSame('failed', $order->payment_status);
        $this->get(route('checkout.success', $order))->assertSee(__('messages.ui.pay_failed_order'));
    }

    public function test_paymob_signature_matches_the_documented_example(): void
    {
        $obj = ['amount_cents' => 100000, 'created_at' => '2024-06-13T11:33:44.592345', 'currency' => 'EGP', 'error_occured' => false,
            'has_parent_transaction' => false, 'id' => 192036465, 'integration_id' => 4097558, 'is_3d_secure' => true, 'is_auth' => false,
            'is_capture' => false, 'is_refunded' => false, 'is_standalone_payment' => true, 'is_voided' => false, 'order' => ['id' => 217503754],
            'owner' => 302852, 'pending' => false, 'source_data' => ['pan' => '2346', 'sub_type' => 'MasterCard', 'type' => 'card'], 'success' => true];
        [$hmac, $text] = $this->signed($obj);
        $this->assertSame('1000002024-06-13T11:33:44.592345EGPfalsefalse1920364654097558truefalsefalsefalsetruefalse217503754302852false2346MasterCardcardtrue', $text);

        config(['services.paymob' => self::KEYS]);
        $valid = (new \ReflectionMethod(PaymobService::class, 'hasValidHmac'));
        $this->assertTrue($valid->invoke(new PaymobService, $obj, $hmac));
        // The browser callback carries the same values flat, as text.
        $flat = array_map(fn ($v) => is_bool($v) ? ($v ? 'true' : 'false') : $v, ['order' => '217503754', 'source_data_pan' => '2346',
            'source_data_sub_type' => 'MasterCard', 'source_data_type' => 'card'] + array_diff_key($obj, ['order' => 1, 'source_data' => 1]));
        $this->assertTrue($valid->invoke(new PaymobService, $flat, $hmac));
        $this->assertFalse($valid->invoke(new PaymobService, ['amount_cents' => 1] + $obj, $hmac));
    }

    public function test_genuine_callback_confirms_the_order(): void
    {
        $order = $this->order();
        config(['services.paymob' => self::KEYS]);
        $this->fakePaymob($this->transaction());
        $obj = $this->transaction();
        $this->postJson('/payment/callback/paymob?hmac='.$this->signed($obj)[0], ['obj' => $obj])->assertOk()->assertJson(['success' => true]);
        $this->assertSame(['paid', 'confirmed'], [$order->refresh()->payment_status, $order->status]);
    }

    public function test_customer_is_sent_back_to_the_order(): void
    {
        $order = $this->order();
        config(['services.paymob' => self::KEYS]);
        $this->fakePaymob($this->transaction());
        $hmac = $this->signed(['id' => 9, 'order' => ['id' => 77], 'success' => true])[0];
        $this->get('/payment/callback/paymob?id=9&order=77&success=true&hmac='.$hmac)->assertRedirect(route('checkout.success', $order));
        $this->assertSame('paid', $order->refresh()->payment_status);
    }

    public function test_callbacks_are_refused_without_keys(): void
    {
        $order = $this->order();
        $cash = $this->order(['order_number' => 'ORD-3', 'payment_method' => 'cod']);

        // Without keys the old code accepted this one: its signature needed no secret.
        foreach (['ORD-1', 'ORD-3'] as $number) {
            $this->postJson('/payment/callback/fawry', ['merchantRefNum' => $number, 'signature' => hash('sha256', $number), 'paymentStatus' => 'PAID'])->assertStatus(400);
        }
        $this->postJson('/payment/callback/cod', ['merchant_order_id' => 'ORD-3'])->assertStatus(400);

        $obj = $this->transaction(['amount_cents' => 100]);
        $this->postJson('/payment/callback/paymob?hmac='.$this->signed($obj, '')[0], ['obj' => $obj])->assertStatus(400);
        $this->assertSame(['pending', 'pending'], [$order->refresh()->payment_status, $cash->refresh()->payment_status]);
    }

    public function test_forged_underpaid_or_borrowed_callbacks_never_pay_an_order(): void
    {
        $order = $this->order();
        $other = $this->order(['order_number' => 'ORD-2']);
        $obj = $this->transaction(['amount_cents' => 100]);
        config(['services.paymob' => self::KEYS]);
        $this->fakePaymob($obj);
        $this->postJson('/payment/callback/paymob?hmac=wrong', ['obj' => $obj])->assertStatus(400);
        $this->assertSame('pending', $order->refresh()->payment_status, 'a forged call changes nothing');

        // Genuine payment, but of 1 pound, and renamed to another order.
        $obj['order']['merchant_order_id'] = 'ORD-2';
        $this->postJson('/payment/callback/paymob?hmac='.$this->signed($obj)[0], ['obj' => $obj, 'merchant_order_id' => 'ORD-2']);
        $this->assertSame(['failed', 'pending'], [$order->refresh()->payment_status, $other->refresh()->payment_status]);
    }
}
