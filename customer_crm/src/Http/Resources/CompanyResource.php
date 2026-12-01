<?php

namespace Kayise\CustomerCrm\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \Kayise\CustomerCrm\Models\Company */
class CompanyResource extends JsonResource
{
    /**
     * @param  \Illuminate\Http\Request  $request
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        $primary = null;
        if ($this->relationLoaded('representatives')) {
            $primary = $this->representatives->first(fn ($person) => (bool) ($person->pivot->is_primary ?? false))
                ?? $this->representatives->first();
        }

        return [
            'id' => $this->id,
            'party_type' => $this->resource::PARTY_TYPE,
            'billing_party_id' => $this->billingPartyId(),
            'name' => $this->name,
            'company_name' => $this->name,
            'display_name' => $this->displayName(),
            'registration_number' => $this->registration_number,
            'vat_number' => $this->vat_number,
            'email' => $this->email,
            'phone' => $this->phone,
            'website' => $this->website,
            'address' => $this->address,
            'province' => $this->province,
            'industry' => $this->industry,
            'status' => $this->status,
            'kind' => $this->status,
            'owner_user_id' => $this->owner_user_id,
            'kit_customer_id' => $this->kit_customer_id,
            'kit_shared_at' => optional($this->kit_shared_at)->toIso8601String(),
            'archived_at' => optional($this->archived_at)->toIso8601String(),
            'archive_reason' => $this->archive_reason,
            'created_at' => optional($this->created_at)->toIso8601String(),
            'updated_at' => optional($this->updated_at)->toIso8601String(),
            'primary_representative' => $primary ? [
                'id' => $primary->id,
                'party_type' => $primary::PARTY_TYPE,
                'billing_party_id' => $primary->billingPartyId(),
                'first_name' => $primary->name,
                'last_name' => $primary->surname,
                'email' => $primary->email,
                'phone' => $primary->phone,
                'role' => $primary->pivot->role ?? null,
                'title' => $primary->pivot->title ?? null,
                'is_primary' => (bool) ($primary->pivot->is_primary ?? false),
            ] : null,
            'representatives' => $this->whenLoaded('representatives', function () {
                return $this->representatives->map(fn ($person) => [
                    'id' => $person->id,
                    'party_type' => $person::PARTY_TYPE,
                    'billing_party_id' => $person->billingPartyId(),
                    'first_name' => $person->name,
                    'last_name' => $person->surname,
                    'email' => $person->email,
                    'phone' => $person->phone,
                    'display_name' => $person->displayName(),
                    'role' => $person->pivot->role ?? null,
                    'title' => $person->pivot->title ?? null,
                    'is_primary' => (bool) ($person->pivot->is_primary ?? false),
                ]);
            }),
        ];
    }
}
