<?php


namespace App\DTO;

abstract class BaseDTO implements IBaseDTO
{
    /**
     * Convert the DTO to a JSON string.
     *
     * @param int $flags JSON encoding options
     * @return string
     */
    public function toJson(int $flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE): string
    {
        return json_encode($this->toArray(), $flags);
    }

    /**
     * Attempt to convert array keys to DTO properties.
     * Override in child class as needed.
     *
     * @param array $data
     * @return static
     */
    public static function fromArray(array $data): static
    {
        return new static(...$data);
    }
}
