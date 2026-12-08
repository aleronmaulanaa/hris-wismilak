<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
| Semua feature test memakai database baru (sqlite in-memory, lihat phpunit.xml)
| yang di-migrate ulang untuk setiap test.
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');
