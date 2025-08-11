<?php

namespace App\Modules\Core\UseCases\Trembita\Nais\Edr\Objects;

use App\Modules\Core\DTO\BaseDTO;
use App\Modules\Core\Models\GEO\Settlement;
use App\Modules\Core\Models\GEO\State;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class SubjectObject extends BaseDTO
{
    public string $id;

    public string $state;

    public string $state_text;

    public ?array $names;

    public string $object_name;

    public ?array $founders;

    public ?array $beneficiaries;

    public ?array $branches;

    public ?array $activity_kinds;

    public ?array $heads;

    public ?array $address;

    public ?array $registration;

    public ?array $assignees;

    public ?array $predecessors;

    public ?array $registrations;

    public ?array $primary_activity_kind;

    public ?array $contacts;

    public ?array $open_enforcements;

    public function isTourOperator(): bool
    {
        return $this->hasActivityKinds(['79.12']);
    }

    public function isHotel(): bool
    {
        return $this->hasActivityKinds(['55.10']);
    }

    public function getContacts(): array
    {
        return $this->contacts['contact'] ?? [];
    }

    public function getEmail(): string
    {
        $email = Arr::get($this->getContacts(), 'email');
        if (is_null($email)) {
            $email = $this->id . '@edr.gov.ua';
        }

        return Str::lower($email);
    }

    public function getHeadName(): string
    {
        $name = trim(Arr::get($this->heads, 'head.last_name') . ' ' . Arr::get($this->heads, 'head.first_middle_name'));
        if (empty($name)) {
            $name = Arr::get($this->founders, 'founder.name');
        }
        if (empty($name)) {
            $name = Arr::get($this->names, 'name');
        }

        return $name;
    }

    public function getAddress(): string
    {
        return Arr::get($this->address, 'address');
    }

    public function getLegalName(): string
    {
        return Arr::get($this->names, 'display');
    }

    public function getName(): string
    {
        return Arr::get($this->names, 'name');
    }

    public function getStateName(): string
    {
        $parts = explode(',', $this->address['parts']['atu']);

        return trim($parts[0]);
    }

    public function getSettlementName(): string
    {
        $parts = explode(',', $this->address['parts']['atu']);

        $settlementIndex = count($parts) - 1;
        $settlementParts = explode(' ', trim($parts[$settlementIndex]));
        array_shift($settlementParts);
        $settlementPart = implode(' ', $settlementParts);

        return trim($settlementPart);
    }

    public function isIndividualEntrepreneur(): bool
    {
        return is_null($this->founders) && is_null($this->heads);
    }

    public function getActivityKindsAsString(): string
    {
        return join(", ", array_map(function ($activityKind) {
            return $activityKind['code'];
        }, $this->activity_kinds['activity_kind']));
    }

    public function getStateId(): ?int
    {
        return State::where('public_name', $this->getStateName())->value('id');
    }

    public function getDistrictId(): ?int
    {
        return Settlement::where('name', $this->getSettlementName())->value('district_id');
    }

    public function getSettlementId(): ?int
    {
        return Settlement::where('name', $this->getSettlementName())->value('id');
    }

    private function hasActivityKinds(array $searchKinds): bool
    {
        foreach ($this->activity_kinds['activity_kind'] ?? [] as $activity_kind) {
            if (in_array($activity_kind['code'], $searchKinds)) {
                return true;
            }
        }

        return false;
    }
}