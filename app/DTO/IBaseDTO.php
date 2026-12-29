<?php

namespace App\DTO;

/**
 * Interface IBaseDTO
 *
 * Defines a contract for Data Transfer Objects (DTOs), including serialization
 * and deserialization methods.
 */
interface IBaseDTO
{
    /**
     * Convert the DTO to a JSON string.
     *
     * @param int $flags Optional JSON encoding options. Defaults to JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE.
     * @return string JSON representation of the DTO.
     */
    public function toJson(int $flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE): string;

    /**
     * Create a DTO instance from an array.
     *
     * @param array $data Associative array of data to populate the DTO.
     * @return static A new instance of the implementing DTO.
     */
    public static function fromArray(array $data): static;
}
