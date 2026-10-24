<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class PageTest extends WebTestCase
{
    public function testPageAProposAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/about');

        $this->assertResponseIsSuccessful();
    }

    public function testAjoutRecetteRedirigeVersLoginSiDeconnecte(): void
    {
        $client = static::createClient();
        $client->request('GET', '/recipes/new');

        $this->assertResponseRedirects('/login');
    }
}