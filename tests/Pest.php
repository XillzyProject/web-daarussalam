<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Pest\Pest;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->in('Feature', 'database/tests/Feature');