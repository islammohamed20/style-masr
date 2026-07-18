<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\User;
use App\Models\AdminNotification;
use App\Observers\OrderObserver;
use App\Services\CartService;
use App\Services\CheckoutService;
use App\Services\ProductService;
use App\Services\ImageService;
use App\Services\ReviewService;
use App\Services\SettingsService;
use App\Services\NotificationService;
use App\Services\Payment\PaymentService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CartService::class);
        $this->app->singleton(CheckoutService::class);
        $this->app->singleton(ProductService::class);
        $this->app->singleton(ImageService::class);
        $this->app->singleton(ReviewService::class);
        $this->app->singleton(SettingsService::class);
        $this->app->singleton(NotificationService::class);
        $this->app->singleton(PaymentService::class);
    }

    public function boot(): void
    {
        // Observers
        Order::observe(OrderObserver::class);

        // New customer registration → admin notification
        Event::listen(Registered::class, function ($event) {
            $user = $event->user;
            if ($user instanceof User && !$user->is_admin) {
                try {
                    AdminNotification::create([
                        'type'    => AdminNotification::TYPE_REGISTRATION,
                        'title'   => 'عميل جديد',
                        'message' => "تسجيل جديد: {$user->name} ({$user->email})",
                        'data'    => ['user_id' => $user->id, 'user_email' => $user->email],
                        'icon'    => 'fas fa-user-plus',
                        'url'     => route('control-style.users.show', $user->id),
                    ]);
                } catch (\Throwable $e) {}
            }
        });

        // Blade directive for Shein price conversion
        \Blade::directive('sheinPrice', function ($expression) {
            return "<?php echo \App\Helpers\SheinPriceHelper::convertPrice($expression); ?>";
        });

        if ($this->app->runningInConsole()) {
            $argv = $_SERVER['argv'] ?? [];
            $command = $argv[1] ?? '';
            $blocked = ['migrate:fresh', 'migrate:refresh', 'migrate:reset', 'db:wipe'];

            $allowReset = filter_var(env('APP_ALLOW_DB_RESET', false), FILTER_VALIDATE_BOOL);
            $isTesting = App::environment('testing');

            if (!$allowReset && !$isTesting && in_array($command, $blocked, true)) {
                fwrite(STDERR, "Blocked destructive command: {$command}. Set APP_ALLOW_DB_RESET=true to allow.\n");
                exit(1);
            }
        }
    }
}