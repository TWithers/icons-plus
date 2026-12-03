<?php

namespace Twithers\IconsPlus\Tests;

use Twithers\IconsPlus\ServiceProvider;
use Statamic\Testing\AddonTestCase;

abstract class TestCase extends AddonTestCase
{
    protected string $addonServiceProvider = ServiceProvider::class;
}
