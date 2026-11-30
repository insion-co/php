<?php

namespace Insion\Types;

use Insion\Core\Json\JsonSerializableType;
use Insion\Core\Json\JsonProperty;
use Insion\Core\Types\ArrayType;

class WebhookRecordPayload extends JsonSerializableType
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
     * @var ?string $name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var string $entity
     */
    #[JsonProperty('entity')]
    public string $entity;

    /**
     * @var value-of<WebhookRecordPayloadStatus> $status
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
     * @var ?WebhookRecordUser $user
     */
    #[JsonProperty('user')]
    public ?WebhookRecordUser $user;

    /**
     * @param array{
     *   id: string,
     *   clientId: string,
     *   protected: bool,
     *   entity: string,
     *   status: value-of<WebhookRecordPayloadStatus>,
     *   statusUpdatedAt: string,
     *   statusUpdatedVia: string,
     *   clientUrl?: ?string,
     *   metadata?: ?array<string, mixed>,
     *   name?: ?string,
     *   user?: ?WebhookRecordUser,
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
        $this->name = $values['name'] ?? null;
        $this->entity = $values['entity'];
        $this->status = $values['status'];
        $this->statusUpdatedAt = $values['statusUpdatedAt'];
        $this->statusUpdatedVia = $values['statusUpdatedVia'];
        $this->user = $values['user'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
