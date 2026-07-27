<?php

use App\Services\ForumCapabilityMap;
use PHPUnit\Framework\TestCase;

final class ForumCapabilityMapTest extends TestCase
{
    public function test_core_modules_are_declared(): void
    {
        $this->assertArrayHasKey('identity', ForumCapabilityMap::MODULES);
        $this->assertContains('2fa', ForumCapabilityMap::MODULES['identity']);
        $this->assertArrayHasKey('admin', ForumCapabilityMap::MODULES);
    }
}
