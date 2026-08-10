<?php

namespace Tests;

class FeatureTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        db()->beginTransaction();
    }
    
    protected function tearDown(): void
    {
        if (db()->inTransaction()) {
            db()->rollBack();
        }
        parent::tearDown();
    }
}
