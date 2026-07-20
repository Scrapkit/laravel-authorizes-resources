<?php

use Scrapkit\AuthorizesResources\Tests\TestCase;
use Scrapkit\AuthorizesResources\Tests\TestSupport\BaseControllerTestCase;
use Scrapkit\AuthorizesResources\Tests\TestSupport\User;

uses(TestCase::class)->in(
    'ArchTest.php',
    'BasePolicyTest.php',
);
uses(BaseControllerTestCase::class)->in(
    'BaseControllerTest.php',
    'BaseControllerResolutionTest.php',
    'BasePolicyIntegrationTest.php',
);

/**
 * Test policies grant access only to users named "authorized".
 */
function actingUser(string $name = 'authorized'): User
{
    return new User(['name' => $name]);
}
