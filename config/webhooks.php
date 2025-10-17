<?php

return [
    // Available webhook events
    'events' => [
        'user.created' => [
            'name' => 'User Created',
            'description' => 'Triggered when a new user registers',
            'is_enabled' => true,
            'endpoint_url' => '/user-created',
        ],
        'user.updated' => [
            'name' => 'User Updated',
            'description' => 'Triggered when user profile is updated',
            'is_enabled' => true,
            'endpoint_url' => '/user-updated',
        ],
        'user.login' => [
            'name' => 'User Login',
            'description' => 'Triggered when user successfully logs in',
            'is_enabled' => true,
            'endpoint_url' => '/user-login',
        ],
        'course.enrolled' => [
            'name' => 'Course Enrolled',
            'description' => 'Triggered when user enrolls in a course',
            'is_enabled' => true,
            'endpoint_url' => '/course-enrolled',
        ],
        'course.payment' => [
            'name' => 'Course Payment',
            'description' => 'Triggered when user pays for a course',
            'is_enabled' => true,
            'endpoint_url' => '/course-payment',
        ],
        'course.progress' => [
            'name' => 'Course Progress',
            'description' => 'Triggered when user completes a chapter item',
            'is_enabled' => true,
            'endpoint_url' => '/course-progress',
        ],
        'course.completed' => [
            'name' => 'Course Completed',
            'description' => 'Triggered when user completes a course',
            'is_enabled' => true,
            'endpoint_url' => '/course-completed',
        ],
        'course.lesson' => [
            'name' => 'Course Lesson Completed',
            'description' => 'Triggered when user completes a course lesson or quiz',
            'is_enabled' => true,
            'endpoint_url' => '/course-lesson-completed',
        ],
        'rewards.earned' => [
            'name' => 'Rewards; Points Earned',
            'description' => 'Triggered when user completes a user earns points',
            'is_enabled' => true,
            'endpoint_url' => '/rewards-points-earned',
        ],
    ],

    // Retry settings
    'retry_times' => 3,
    'retry_delay' => 60, // 1min, 5min, 15min (in seconds)
    'timeout' => 30, // seconds

    // Security
    'secret_key' => env('WEBHOOK_SECRET_KEY', ''),

    // Enable/disable webhook system globally
    'enabled' => env('WEBHOOKS_ENABLED', true),
];
