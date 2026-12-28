<?php
/**
 * Tests for BeginnerCoderAI
 */

use PHPUnit\Framework\TestCase;
use Beginnercoderai\Beginnercoderai;

class BeginnercoderaiTest extends TestCase {
    private Beginnercoderai $instance;

    protected function setUp(): void {
        $this->instance = new Beginnercoderai(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Beginnercoderai::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
