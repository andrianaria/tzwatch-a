<?php

namespace App\Logic\Providers;

use Facebook\Facebook;

class FacebookProvider
{
    protected $facebook;

    public function __construct()
    {
        $this->facebook = new Facebook([
            'app_id' => config('services.facebook.client_id'),
            'app_secret' => config('services.facebook.client_secret'),
            'default_graph_version' => 'v11.0'
        ]);
    }
}
