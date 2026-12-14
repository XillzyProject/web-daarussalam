<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Pest\Pest;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->in('Feature');

/**
 * Helper untuk group BB-01 tests
 */
function bb01(): void
{
    uses()->group('bb01');
}