<?php

namespace App\Tests\Twig;

use App\Twig\AppExtension;
use PHPUnit\Framework\TestCase;

class AppExtensionTest extends TestCase
{
    public function testMoinsDUneHeure(): void
    {
        $extension = new AppExtension();

        $this->assertSame('45 min', $extension->formatDuree(45));
    }

    public function testHeuresEtMinutes(): void
    {
        $extension = new AppExtension();

        $this->assertSame('1h31', $extension->formatDuree(90));
    }

    public function testHeuresPleines(): void
    {
        $extension = new AppExtension();

        $this->assertSame('2h', $extension->formatDuree(120));
    }

    public function testMinutesSurDeuxChiffres(): void
    {
        $extension = new AppExtension();

        $this->assertSame('1h05', $extension->formatDuree(65));
    }
}