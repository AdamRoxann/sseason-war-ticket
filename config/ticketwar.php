<?php

return [
    'active_sessions' => (int) env('TICKET_ACTIVE_SESSIONS', 100),
    'access_minutes' => (int) env('TICKET_ACCESS_MINUTES', 3),
    'checkout_minutes' => (int) env('CHECKOUT_ACCESS_MINUTES', 5),
    'max_per_user' => 1,
    'show_entry_buttons' => env('SHOW_ENTRY_BUTTONS', true),
    'anthropic_api_key' => env('ANTHROPIC_API_KEY'),
];
