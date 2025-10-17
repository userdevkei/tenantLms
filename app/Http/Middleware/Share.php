<?php

namespace App\Http\Middleware;

use App\Http\Controllers\Web\CartManagerController;
use App\Mixins\Financial\MultiCurrency;
use App\Mixins\PurchaseNotifications\PurchaseNotificationsHelper;
use App\Models\Cart;
use App\Models\CartDiscount;
use App\Models\Currency;
use App\Models\FloatingBar;
use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class Share
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
//    public function handle($request, Closure $next)
//    {
//
//        $purchaseNotificationsHelper = new PurchaseNotificationsHelper();
//        $purchaseNotifications = $purchaseNotificationsHelper->getDisplayableNotifications();
//        view()->share('purchaseNotifications', $purchaseNotifications);
//
//
//        if (auth()->check()) {
//            $user = auth()->user();
//            view()->share('authUser', $user);
//
//            if (!$user->isAdmin()) {
//
//                $unReadNotifications = $user->getUnReadNotifications();
//
//                view()->share('unReadNotifications', $unReadNotifications);
//            }
//        }
//
//        $cartManagerController = new CartManagerController();
//        $carts = $cartManagerController->getCarts();
//        $totalCartsPrice = Cart::getCartsTotalPrice($carts);
//
//        view()->share('userCarts', $carts);
//        view()->share('totalCartsPrice', $totalCartsPrice);
//
//        $cartDiscount = CartDiscount::query()->where('enable', true)->count();
//        view()->share('userCartDiscount', $cartDiscount);
//
//        $generalSettings = getGeneralSettings();
//        view()->share('generalSettings', $generalSettings);
//
//
//        $currency = currencySign();
//        view()->share('currency', $currency);
//
//        if (getFinancialCurrencySettings('multi_currency')) {
//            $multiCurrency = new MultiCurrency();
//            $currencies = $multiCurrency->getCurrencies();
//
//            if ($currencies->isNotEmpty()) {
//                view()->share('currencies', $currencies);
//            }
//        }
//
//
//        // locale config
//        if (!Session::has('locale')) {
//            Session::put('locale', mb_strtolower(getDefaultLocale()));
//        }
//        App::setLocale(session('locale'));
//
//        view()->share('categories', \App\Models\Category::getCategories());
//        view()->share('navbarPages', getNavbarLinks());
//
//
//        if (!$request->is("course/learning*")) {
//            $floatingBar = FloatingBar::getFloatingBar($request);
//            view()->share('floatingBar', $floatingBar);
//        }
//
//        $userTimezone = getTimezone();
//        config()->set('app.timezone', $userTimezone);
//
//        return $next($request);
//    }

    public function handle($request, Closure $next)
    {
        try {
            // Purchase Notifications (safe)
            if (class_exists(PurchaseNotificationsHelper::class)) {
                $purchaseNotificationsHelper = new PurchaseNotificationsHelper();
                $purchaseNotifications = $purchaseNotificationsHelper->getDisplayableNotifications() ?? collect();
            } else {
                $purchaseNotifications = collect();
            }
            view()->share('purchaseNotifications', $purchaseNotifications);

        } catch (\Throwable $e) {
            \Log::warning("Purchase notification load failed: " . $e->getMessage());
            view()->share('purchaseNotifications', collect());
        }

        // Auth User Sharing
        try {
            if (auth()->check()) {
                $user = auth()->user();
                view()->share('authUser', $user);

                if (method_exists($user, 'isAdmin') && !$user->isAdmin()) {
                    $unReadNotifications = method_exists($user, 'getUnReadNotifications')
                        ? $user->getUnReadNotifications()
                        : collect();
                    view()->share('unReadNotifications', $unReadNotifications);
                }
            }
        } catch (\Throwable $e) {
            \Log::warning("Auth user data share failed: " . $e->getMessage());
        }

        // Carts (safe)
        try {
            if (class_exists(\App\Http\Controllers\Web\CartManagerController::class)) {
                $cartManagerController = new \App\Http\Controllers\Web\CartManagerController();
                $carts = $cartManagerController->getCarts() ?? collect();
                $totalCartsPrice = \App\Models\Cart::getCartsTotalPrice($carts) ?? 0;
            } else {
                $carts = collect();
                $totalCartsPrice = 0;
            }
            view()->share('userCarts', $carts);
            view()->share('totalCartsPrice', $totalCartsPrice);
        } catch (\Throwable $e) {
            view()->share('userCarts', collect());
            view()->share('totalCartsPrice', 0);
            \Log::warning("Cart share failed: " . $e->getMessage());
        }

        // Cart Discount
        try {
            $cartDiscount = \App\Models\CartDiscount::query()->where('enable', true)->count();
            view()->share('userCartDiscount', $cartDiscount);
        } catch (\Throwable $e) {
            view()->share('userCartDiscount', 0);
        }

        // General Settings
        try {
            $generalSettings = function_exists('getGeneralSettings') ? getGeneralSettings() : [];
            view()->share('generalSettings', $generalSettings);
        } catch (\Throwable $e) {
            view()->share('generalSettings', []);
        }

        // Currency
        try {
            $currency = function_exists('currencySign') ? currencySign() : '$';
            view()->share('currency', $currency);
        } catch (\Throwable $e) {
            view()->share('currency', '$');
        }

        // Multi Currency
        try {
            if (function_exists('getFinancialCurrencySettings') && getFinancialCurrencySettings('multi_currency')) {
                $multiCurrency = new \App\Utility\MultiCurrency();
                $currencies = $multiCurrency->getCurrencies();
                if ($currencies->isNotEmpty()) {
                    view()->share('currencies', $currencies);
                }
            }
        } catch (\Throwable $e) {}

        // Locale handling
        try {
            if (!\Session::has('locale')) {
                \Session::put('locale', mb_strtolower(getDefaultLocale() ?? 'en'));
            }
            \App::setLocale(session('locale'));
        } catch (\Throwable $e) {}

        // Categories
        try {
            view()->share('categories', \App\Models\Category::getCategories() ?? []);
        } catch (\Throwable $e) {}

        // Navbar
        try {
            view()->share('navbarPages', function_exists('getNavbarLinks') ? getNavbarLinks() : []);
        } catch (\Throwable $e) {}

        // Floating Bar
        try {
            if (!$request->is("course/learning*")) {
                $floatingBar = \App\Models\FloatingBar::getFloatingBar($request);
                view()->share('floatingBar', $floatingBar);
            }
        } catch (\Throwable $e) {}

        // Timezone
        try {
            $userTimezone = function_exists('getTimezone') ? getTimezone() : config('app.timezone');
            config()->set('app.timezone', $userTimezone);
        } catch (\Throwable $e) {}

        return $next($request);
    }


}
