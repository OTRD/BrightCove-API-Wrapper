<?php

namespace Brightcove\API;

abstract class API
{
    protected ?string $account = null;

    protected ?Client $client = null;

    public function __construct(Client $client, string $account)
    {
        $this->client = $client;
        $this->account = $account;
    }
}
