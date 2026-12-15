<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Pest\Pest;
use Tests\TestCase;

error_log("Loading root pest.php");
uses(TestCase::class, RefreshDatabase::class)->in('Feature', 'database/tests/Feature');
error_log("Loaded root pest.php");

/**
 * Helper untuk group BB-01 tests
 */
function bb01(): void
{
    uses()->group('bb01');
}

/**
 * Helper untuk group BB-02 tests
 */
function bb02(): void
{
    uses()->group('bb02');
}

/**
 * Helper untuk group BB-03 tests
 */
function bb03(): void
{
    uses()->group('bb03');
}

/**
 * Helper untuk group BB-04 tests
 */
function bb04(): void
{
    uses()->group('bb04');
}