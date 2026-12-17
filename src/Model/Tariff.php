<?php

declare(strict_types=1);

namespace PrroCloud\Prro\Model;

use PrroCloud\Prro\Internal\Attribute\Json;
use PrroCloud\Prro\Internal\Attribute\ListOf;
use PrroCloud\Prro\Money\Kopecks;

/**
 * Тариф, за яким рахували.
 */
final readonly class Tariff
{
    /**
     * @param Kopecks         $pricePerReceipt ціна чека до першого порога з priceTiers
     * @param list<PriceTier> $priceTiers      ціни чека за обсягом, від найменшого порога; чеки кожної каси
     *                                         рахуються окремо за календарний місяць за київським часом.
     *                                         Порожній — одна ціна для всіх чеків. Сервер до 0.11.0 поля
     *                                         не надсилає, і воно читається як порожній масив
     */
    public function __construct(
        #[Json('plan_id')] public string $planId = '',
        #[Json('price_per_receipt')] public Kopecks $pricePerReceipt = new Kopecks('0'),
        #[Json('price_tiers'), ListOf(PriceTier::class)] public array $priceTiers = [],
    ) {}
}
