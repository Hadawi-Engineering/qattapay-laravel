<?php

namespace QattaPay\Laravel\Resources;

use QattaPay\Laravel\Http\ApiClient;

/**
 * Wraps the `/intents` API endpoints.
 */
class Intents
{
    public function __construct(
        private readonly ApiClient $http,
    ) {}

    /**
     * Create a checkout intent.
     *
     * Returns an `{ intent, redirectUrl }` pair — send `redirectUrl` to the
     * browser or pass `intent.id` to the Blade checkout button / browser SDK.
     *
     * Amounts are in the currency's smallest unit (halalas for SAR).
     *
     * Optional:
     * - `customer.phone` — the organizer's mobile in E.164 (`+9665XXXXXXXX` for SAR,
     *   `+9715XXXXXXXX` for AED). Checkout opens on code entry, sends the code to
     *   that number on arrival, and only that number can start the group payment.
     * - `display.items = 'hidden'` — shoppers see one summary line with the total
     *   instead of the items, and pay-by-product is off. `itemSnapshot` becomes
     *   optional; when sent, it stays in your dashboard and the `order.funded`
     *   webhook. Set the line with `summaryLabel` / `summaryLabelAr`.
     *
     * @param  array{
     *     itemSnapshot?: list<array{name: string, nameAr?: string, price: int, image?: string, reference?: string}>,
     *     totalAmount: int,
     *     currency?: string,
     *     metadata?: array<string, mixed>,
     *     customer?: array{phone: string},
     *     display?: array{items?: 'shown'|'hidden', summaryLabel?: string, summaryLabelAr?: string}
     * }  $params
     * @return array{intent: array<string, mixed>, redirectUrl: string}
     */
    public function create(array $params): array
    {
        /** @var array{intent: array<string, mixed>, redirectUrl: string} */
        return $this->http->request('POST', '/intents', $params);
    }

    /**
     * Fetch details of an existing intent.
     *
     * @return array{intent: array<string, mixed>}
     */
    public function get(string $intentId): array
    {
        /** @var array{intent: array<string, mixed>} */
        return $this->http->request('GET', '/intents/'.rawurlencode($intentId));
    }
}
