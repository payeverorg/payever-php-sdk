<?php

namespace Payever\Tests\Unit\Payever\Core\Fake;

/**
 * A client for another payever host.
 */
class OtherHostApiClient extends TestApiClient
{
    public const URL_SANDBOX = 'https://other-host.sandbox.test/';
    public const URL_LIVE = 'https://other-host.live.test/';
}
