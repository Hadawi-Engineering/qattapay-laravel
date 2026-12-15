<?php

namespace QattaPay\Laravel\Tests\Unit;

use Illuminate\Support\Facades\Http;
use Orchestra\Testbench\TestCase;
use QattaPay\Laravel\QattaPayClient;
use QattaPay\Laravel\QattaPayServiceProvider;

class IntentsTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [QattaPayServiceProvider::class];
    }

    public function test_create_sends_customer_and_display_without_items(): void
    {
        Http::fake([
            'https://dev.qatta.sa/api/intents' => Http::response([
                'intent' => ['id' => 'int_1', 'hideItems' => true],
                'redirectUrl' => 'https://dev.qatta.sa/checkout/int_1',
            ], 201),
        ]);

        $client = new QattaPayClient(['api_key' => 'test_key', 'mode' => 'dev']);
        $result = $client->intents()->create([
            'totalAmount' => 24500,
            'currency' => 'SAR',
            'customer' => ['phone' => '+966512345678'],
            'display' => ['items' => 'hidden', 'summaryLabel' => 'Order #881'],
        ]);

        $this->assertSame('int_1', $result['intent']['id']);
        Http::assertSent(fn ($request) => $request->method() === 'POST'
            && str_ends_with($request->url(), '/intents')
            && $request['customer'] === ['phone' => '+966512345678']
            && $request['display'] === ['items' => 'hidden', 'summaryLabel' => 'Order #881']
            && ! isset($request['itemSnapshot']));
    }
}
