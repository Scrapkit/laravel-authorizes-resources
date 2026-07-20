<?php

namespace Scrapkit\AuthorizesResources\Tests\TestSupport\Http\Controllers;

use Illuminate\Http\Response;
use Scrapkit\AuthorizesResources\Http\Controllers\BaseController;

/**
 * Controller with no matching Report model and no opt-out: requests
 * must fail closed.
 */
class ReportController extends BaseController
{
    public function index(): Response
    {
        return response()->noContent();
    }
}
