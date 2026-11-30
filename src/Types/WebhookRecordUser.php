<?php

namespace Insion\Types;

use Insion\Core\Json\JsonSerializableType;
use Insion\Core\Json\JsonProperty;
use Insion\Core\Types\ArrayType;

class WebhookRecordUser extends JsonSerializableType
{
    /**
     * @var string $id
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var string $clientId
     */
    #[JsonProperty('clientId')]
    public string $clientId;

    /**
     * @var ?string $clientUrl
     */
    #[JsonProperty('clientUrl')]
    public ?string $clientUrl;

    /**
     * @var bool $protected
     */
    #[JsonProperty('protected')]
    public bool $protected;

    /**
     * @var ?array<string, mixed> $metadata
     */
    #[JsonProperty('metadata'), ArrayType(['string' => 'mixed'])]
    public ?array $metadata;

    /**
     * @var ?value-of<WebhookRecordUserStatus> $status
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $statusUpdatedAt Unix timestamp in milliseconds.
     */
    #[JsonProperty('statusUpdatedAt')]
    public ?string $statusUpdatedAt;

    /**
     * @param array{
     *   id: string,
     *   clientId: string,
     *   protected: bool,
     *   clientUrl?: ?string,
     *   metadata?: ?array<string, mixed>,
     *   status?: ?value-of<WebhookRecordUserStatus>,
     *   statusUpdatedAt?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->clientId = $values['clientId'];
        $this->clientUrl = $values['clientUrl'] ?? null;
        $this->protected = $values['protected'];
        $this->metadata = $values['metadata'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->statusUpdatedAt = $values['statusUpdatedAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
