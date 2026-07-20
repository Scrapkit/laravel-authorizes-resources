<?php

namespace Scrapkit\AuthorizesResources\Tests\TestSupport\Policies\Inherited;

use Scrapkit\AuthorizesResources\Policies\BasePolicy;

/**
 * Policy inheriting every ability from BasePolicy: authorization is
 * resolved purely through the conventional permission names (post:*).
 */
class PostPolicy extends BasePolicy {}
