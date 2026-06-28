<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Stripe extends BaseConfig
{
    public $secret_key;
    public $publishable_key;

public function __construct()
{
    parent::__construct();

    $this->secret_key = getenv('STRIPE_SECRET_KEY');
    $this->publishable_key = getenv('STRIPE_PUBLISHABLE_KEY');
}
}
