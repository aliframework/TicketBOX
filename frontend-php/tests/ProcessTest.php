<?php

require_once __DIR__ . '/../PayloadBuilder.php';

use PHPUnit\Framework\TestCase;

class ProcessTest extends TestCase
{
    public function testPayloadCreation()
    {
        $payload = PayloadBuilder::build(
            "VIP",
            500000,
            5,
            true
        );

        $this->assertNotEmpty($payload);
    }

    public function testContainsQuantity()
    {
        $payload = PayloadBuilder::build(
            "VIP",
            500000,
            5,
            true
        );

        $this->assertStringContainsString(
            "quantity",
            $payload
        );
    }

    public function testContainsTicketType()
    {
        $payload = PayloadBuilder::build(
            "VIP",
            500000,
            5,
            true
        );

        $this->assertStringContainsString(
            "VIP",
            $payload
        );
    }
}