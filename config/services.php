<?php

return [

    "postmark" => [
        "token" => env("POSTMARK_TOKEN"),
    ],

    "ses" => [
        "key" => env("AWS_ACCESS_KEY_ID"),
        "secret" => env("AWS_SECRET_ACCESS_KEY"),
        "region" => env("AWS_DEFAULT_REGION", "us-east-1"),
    ],

    "resend" => [
        "key" => env("RESEND_KEY"),
    ],

    "slack" => [
        "notifications" => [
            "bot_user_oauth_token" => env("SLACK_BOT_USER_OAUTH_TOKEN"),
            "channel" => env("SLACK_BOT_USER_DEFAULT_CHANNEL"),
        ],
    ],

    "paymob" => [
        "api_key" => env("PAYMOB_API_KEY"),
        "integration_id" => env("PAYMOB_INTEGRATION_ID"),
        "iframe_id" => env("PAYMOB_IFRAME_ID"),
        "hmac_secret" => env("PAYMOB_HMAC_SECRET"),
        "live" => env("PAYMOB_LIVE", false),
    ],

    "fawry" => [
        "merchant_code" => env("FAWRY_MERCHANT_CODE"),
        "security_key" => env("FAWRY_SECURITY_KEY"),
        "live" => env("FAWRY_LIVE", false),
    ],

    "otcommerce" => [
        "api_key" => env("OTCOMMERCE_API_KEY"),
        "base_url" => env("OTCOMMERCE_API_BASE_URL", "https://otapi-shein.p.rapidapi.com"),
    ],
];