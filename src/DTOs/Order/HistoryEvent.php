<?php

declare(strict_types=1);

namespace Daika7ana\Bookurier\DTOs\Order;

use Daika7ana\Bookurier\Enums\Status;

/**
 * One awb_history.php event. The last event in the list is the current status.
 */
final readonly class HistoryEvent
{
    /**
     * @param string|null $statusId Null when the partner courier sends free text only.
     * @param string $date Vendor "data", formatted dd.mm.yyyy or dd.mm.yyyy HH:MM.
     * @param string $sortDate Vendor "sort_date", formatted Y-m-d H:i:s or Y-m-d.
     * @param string $obs Vendor "obs"; partner couriers send a single-key object such as {"0":"Romania"}.
     */
    public function __construct(
        public string $date,
        public ?string $statusId,
        public string $statusName,
        public string $obs,
        public string $sortDate,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $statusId = self::string($data['status_id'] ?? null);

        return new self(
            date: self::string($data['data'] ?? null),
            statusId: $statusId === '' ? null : $statusId,
            statusName: self::string($data['status_name'] ?? null),
            obs: self::string($data['obs'] ?? null),
            sortDate: self::string($data['sort_date'] ?? null),
        );
    }

    private static function string(mixed $value): string
    {
        if (is_scalar($value)) {
            return (string) $value;
        }

        if (! is_array($value)) {
            return '';
        }

        $parts = array_filter(
            array_map(static fn(mixed $item): string => self::string($item), $value),
            static fn(string $part): bool => $part !== '',
        );

        return implode("\n", $parts);
    }

    public function status(): ?Status
    {
        return $this->statusId === null || ! preg_match('/^-?\d+$/', $this->statusId) ? null : Status::tryFrom((int) $this->statusId);
    }
}
