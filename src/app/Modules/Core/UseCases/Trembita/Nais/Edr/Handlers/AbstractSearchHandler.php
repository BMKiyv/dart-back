<?php

namespace App\Modules\Core\UseCases\Trembita\Nais\Edr\Handlers;

use App\Modules\Core\UseCases\CaseHandler;

abstract class AbstractSearchHandler implements CaseHandler
{
    protected function getTrembitaHost(): string
    {
        return config('trembita.host');
    }

    protected function sendRequest(string $data): string
    {
        $ch = curl_init($this->getTrembitaHost());
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: text/xml']);
        curl_setopt($ch, CURLOPT_TIMEOUT, 120);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $output = curl_exec($ch);
        curl_close($ch);

        return $output;
    }

    protected function simpleXMLElementToArray($xml): array
    {
        $array = (array)$xml;
        foreach (array_slice($array, 0) as $key => $value) {
            if ($value instanceof \SimpleXMLElement) {
                $array[$key] = empty((array)$value) ? null : $this->simpleXMLElementToArray($value);
            } elseif (is_array($value)) {
                $array[$key] = empty($value) ? null : array_map([$this, 'simpleXMLElementToArray'], $value);
            }
        }

        return $array;
    }
}