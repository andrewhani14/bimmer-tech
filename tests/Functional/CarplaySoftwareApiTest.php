<?php

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class CarplaySoftwareApiTest extends WebTestCase
{
    public function testVersionRequired(): void
    {
        $client = static::createClient();
        $client->request('POST', '/api2/carplay/software/version', [
            'hwVersion' => 'CPAA_2024.01.01',
        ]);

        self::assertResponseIsSuccessful();
        $data = json_decode($client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame('Version is required', $data['msg']);
    }

    public function testHwRequired(): void
    {
        $client = static::createClient();
        $client->request('POST', '/api2/carplay/software/version', [
            'version' => '3.3.3.mmipri.c',
        ]);

        self::assertResponseIsSuccessful();
        $data = json_decode($client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame('HW Version is required', $data['msg']);
    }

    public function testInvalidHwPattern(): void
    {
        $client = static::createClient();
        $client->request('POST', '/api2/carplay/software/version', [
            'version' => '3.3.3.mmipri.c',
            'hwVersion' => 'INVALID',
        ]);

        self::assertResponseIsSuccessful();
        $data = json_decode($client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame('There was a problem identifying your software. Contact us for help.', $data['msg']);
    }

    public function testMatchCicStHardware(): void
    {
        $client = static::createClient();
        $client->request('POST', '/api2/carplay/software/version', [
            'version' => '3.3.3.mmipri.c',
            'hwVersion' => 'CPAA_2024.01.01',
            'mcuVersion' => '',
        ]);

        self::assertResponseIsSuccessful();
        $data = json_decode($client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);
        self::assertTrue($data['versionExist']);
        self::assertStringContainsString('v3.3.7', $data['msg']);
        self::assertStringContainsString('drive.google.com', $data['st']);
        self::assertSame('', $data['gd']);
    }

    public function testLatestVersionUptoDate(): void
    {
        $client = static::createClient();
        $client->request('POST', '/api2/carplay/software/version', [
            'version' => '3.3.7.mmipri.c',
            'hwVersion' => 'CPAA_2024.01.01',
            'mcuVersion' => '',
        ]);

        self::assertResponseIsSuccessful();
        $data = json_decode($client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);
        self::assertTrue($data['versionExist']);
        self::assertSame('Your system is upto date!', $data['msg']);
        self::assertSame('', $data['st']);
        self::assertSame('', $data['gd']);
    }

    public function testJsonBodyIsAccepted(): void
    {
        $client = static::createClient();
        $client->request(
            'POST',
            '/api2/carplay/software/version',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'version' => '3.3.7.mmipri.c',
                'hwVersion' => 'CPAA_2024.01.01',
                'mcuVersion' => '',
            ], JSON_THROW_ON_ERROR)
        );

        self::assertResponseIsSuccessful();
        $data = json_decode($client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);
        self::assertTrue($data['versionExist']);
        self::assertSame('Your system is upto date!', $data['msg']);
    }

    public function testPublicDownloadPageLoads(): void
    {
        $client = static::createClient();
        $client->request('GET', '/carplay/software-download');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'CarPlay / Android Auto MMI');
    }
}
