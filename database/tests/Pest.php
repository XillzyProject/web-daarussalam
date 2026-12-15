<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Pest\Pest;
use Tests\TestCase;

error_log("Loading database/tests/Pest.php");

uses(TestCase::class, RefreshDatabase::class)->in('Feature');

error_log("Loaded database/tests/Pest.php");