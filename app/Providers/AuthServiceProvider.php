<?php

namespace App\Providers;

use App\Models\Api\CourseForumAnswer;
use App\Models\Webinar;
use App\Models\CourseForum;
use App\Models\Section;
use App\Policies\CourseForumAnswerPolicy;
use App\Policies\CourseForumPolicy;
use App\Policies\WebinarPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        CourseForum::class => CourseForumPolicy::class,
        CourseForumAnswer::class => CourseForumAnswerPolicy::class,
        Webinar::class => WebinarPolicy::class
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
//    public function boot()
//    {
//        $this->registerPolicies();
//
//        dd(tenant());
//        // CRITICAL: Only load sections if tenant database is accessible
//        if (!shouldAccessTenantDatabase() || !tenantTableExists('sections')) {
//            return;
//        }
//
//        try {
//            $minutes = 60 * 60; // 1 hour
//            $cacheKey = tenantCacheKey('sections');
//
//            $sections = Cache::remember($cacheKey, $minutes, function () {
//                return \App\Models\Section::all();
//            });
//
//            dd($sections);
//            foreach ($sections as $section) {
//                $abilityName = (string) $section->name; // ✅ force string type
//
//                Gate::define($abilityName, function (\App\User $user) use ($abilityName) {
//                    return $user->hasPermission($abilityName);
//                });
//            }
//
//        } catch (\Exception $e) {
//            \Log::error('AuthServiceProvider sections load error: ' . $e->getMessage());
//        }
//    }
    public function boot()
    {
        $this->registerPolicies();

        // Fallback gate check for section permissions
        Gate::after(function ($user, $ability, $result) {
            // If already authorized or denied, respect that
            if ($result !== null) {
                return $result;
            }

            // Only check if we have tenant context
            if (!tenant() || !shouldAccessTenantDatabase() || !tenantTableExists('sections')) {
                return null;
            }

            try {
                $minutes = 60 * 60;
                $cacheKey = tenantCacheKey('sections_abilities');

                $sectionNames = Cache::remember($cacheKey, $minutes, function () {
                    return \App\Models\Section::pluck('name')->toArray();
                });

                // Check if this ability is a section permission
                if (in_array($ability, $sectionNames, true)) {
                    return $user->hasPermission($ability);
                }
            } catch (\Exception $e) {
                \Log::error('Gate::after section check error: ' . $e->getMessage());
            }

            return null;
        });
    }
}
