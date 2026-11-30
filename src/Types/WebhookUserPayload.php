<?php

namespace Insion\Types;

use Insion\Core\Json\JsonSerializableType;
use Insion\Core\Json\JsonProperty;
use Insion\Core\Types\ArrayType;

class WebhookUserPayload extends JsonSerializableType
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
     * @var value-of<WebhookUserPayloadStatus> $status
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var string $statusUpdatedAt Unix timestamp in milliseconds.
     */
    #[JsonProperty('statusUpdatedAt')]
    public string $statusUpdatedAt;

    /**
     * @var string $statusUpdatedVia
     */
    #[JsonProperty('statusUpdatedVia')]
    public string $statusUpdatedVia;

    /**
     * @param array{
     *   id: string,
     *   clientId: string,
     *   protected: bool,
     *   status: value-of<WebhookUserPayloadStatus>,
     *   statusUpdatedAt: string,
     *   statusUpdatedVia: string,
     *   clientUrl?: ?string,
     *   metadata?: ?array<string, mixed>,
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
        $this->status = $values['status'];
        $this->statusUpdatedAt = $values['statusUpdatedAt'];
        $this->statusUpdatedVia = $values['statusUpdatedVia'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
