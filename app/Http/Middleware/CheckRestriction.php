<?php

namespace App\Http\Middleware;

use App\Models\IpRestriction;
use Closure;
use Illuminate\Http\Request;
use Torann\GeoIP\Facades\GeoIP;

class CheckRestriction
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse) $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
//    public function handle(Request $request, Closure $next)
//    {
//        $block = false;
//        $userIp = $request->ip();
//
//        $restrictions = IpRestriction::query()->get();
//
//        foreach ($restrictions as $restriction) {
//            $block = $this->checkIpRestriction($restriction, $userIp);
//        }
//
//        if ($block) {
//            return redirect(route('restrictionRoute'));
//        }
//
//        return $next($request);
//    }

    public function handle(Request $request, Closure $next)
    {
        $userIp = $request->ip();
        $block = false;

        try {
            // ✅ Prevent crashes if table does not exist (Installer/tenant setup)
            if (!\Schema::hasTable('ip_restrictions')) {
                return $next($request);
            }

            // ✅ Load only enabled restrictions
            $restrictions = \App\Models\IpRestriction::query()
                ->where('status', 1)
                ->get();

            foreach ($restrictions as $restriction) {
                if ($this->checkIpRestriction($restriction, $userIp)) {
                    $block = true;
                    break; // ✅ Stop immediately if a rule blocks the user
                }
            }
        } catch (\Throwable $e) {
            // ✅ Fail-safe: don’t block access on DB error
            \Log::warning("IP restriction check failed: " . $e->getMessage());
            return $next($request);
        }

        if ($block) {
            return redirect()->route('restrictionRoute'); // ✅ cleaner version
        }

        return $next($request);
    }


    private function checkIpRestriction($restriction, $ip): bool
    {
        $block = false;

        if ($restriction->type == "country") {
            try {
                $location = GeoIP::getLocation($ip);

                if (!empty($location)) {
                    $userCountryCode = $location['iso_code'] ?? null;

                    $block = !!($restriction->value == $userCountryCode);
                }
            } catch (\Exception $exception) {

            }
        } elseif ($restriction->type == "full_ip") {
            $block = !!($restriction->value == $ip);
        } elseif ($restriction->type == "ip_range") {
            $block = $this->checkIpRange($ip, $restriction->value);
        }

        return $block;
    }

    private function checkIpRange($ip, $ipRange)
    {
        $ipParts = explode('.', $ip);
        $ipRangeParts = explode('.', $ipRange);

        for ($i = 0; $i < count($ipParts); $i++) {
            if ($ipRangeParts[$i] != '*' and $ipParts[$i] != $ipRangeParts[$i]) {
                return false;
            }
        }

        return true;
    }
}
