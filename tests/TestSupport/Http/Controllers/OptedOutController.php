<?php

namespace Scrapkit\AuthorizesResources\Tests\TestSupport\Http\Controllers;

use Illuminate\Http\Response;
use Scrapkit\AuthorizesResources\Http\Controllers\BaseController;

/**
 * Controller with no matching model that explicitly opts out of
 * automatic resource authorization.
 */
class OptedOutController extends BaseController
{
    protected static bool $authorizesResources = false;

    public function index(): Response
    {
        return response()->noContent();
    }
}
