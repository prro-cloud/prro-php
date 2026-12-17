<?php

declare(strict_types=1);

namespace PrroCloud\Prro\Model;

use PrroCloud\Prro\Internal\Attribute\Json;
use PrroCloud\Prro\Money\Kopecks;

/**
 * Ціна чека понад порогову кількість чеків каси за місяць.
 */
final readonly class PriceTier
{
    /**
     * @param int     $aboveReceipts поріг: ціна діє для чеків каси, номер яких у місяці більший за нього
     * @param Kopecks $price         ціна одного такого чека
     */
    public function __construct(
        #[Json('above_receipts')] public int $aboveReceipts = 0,
        #[Json('price')] public Kopecks $price = new Kopecks('0'),
    ) {}
}
