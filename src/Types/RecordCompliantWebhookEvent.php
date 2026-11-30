<?php

namespace Insion\Types;

use Insion\Core\Json\JsonSerializableType;
use Insion\Core\Json\JsonProperty;

class RecordCompliantWebhookEvent extends JsonSerializableType
{
    /**
     * @var string $id ID of the moderation or user action that produced the event.
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var string $eventId Stable webhook ID for deduplication across deliveries.
     */
    #[JsonProperty('eventId')]
    public string $eventId;

    /**
     * @var value-of<RecordCompliantWebhookEventEvent> $event
     */
    #[JsonProperty('event')]
    public string $event;

    /**
     * @var string $timestamp Unix timestamp in milliseconds.
     */
    #[JsonProperty('timestamp')]
    public string $timestamp;

    /**
     * @var WebhookRecordPayload $payload
     */
    #[JsonProperty('payload')]
    public WebhookRecordPayload $payload;

    /**
     * @var ?bool $test True for a synthetic test event.
     */
    #[JsonProperty('test')]
    public ?bool $test;

    /**
     * @param array{
     *   id: string,
     *   eventId: string,
     *   event: value-of<RecordCompliantWebhookEventEvent>,
     *   timestamp: string,
     *   payload: WebhookRecordPayload,
     *   test?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->eventId = $values['eventId'];
        $this->event = $values['event'];
        $this->timestamp = $values['timestamp'];
        $this->payload = $values['payload'];
        $this->test = $values['test'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
