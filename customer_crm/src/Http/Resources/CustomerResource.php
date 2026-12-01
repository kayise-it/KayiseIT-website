<?php

namespace Kayise\CustomerCrm\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \Kayise\CustomerCrm\Models\Customer */
class CustomerResource extends JsonResource
{
    /**
     * @param  \Illuminate\Http\Request  $request
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'party_type' => $this->resource::PARTY_TYPE,
            'billing_party_id' => $this->billingPartyId(),
            'kind' => $this->status,
            'status' => $this->status,
            'pipeline_status' => $this->pipeline_status,
            'stage' => $this->stage,
            'priority' => $this->priority,
            'first_name' => $this->name,
            'last_name' => $this->surname,
            'contact_person' => $this->contactPerson(),
            'email' => $this->email,
            'phone' => $this->phone,
            'company' => $this->company,
            'company_name' => $this->company,
            'title' => $this->title,
            'address' => $this->address,
            'province' => $this->province,
            'industry' => $this->industry,
            'lead_source' => $this->lead_source,
            'expected_value' => $this->expected_value !== null ? (float) $this->expected_value : 0,
            'owner_user_id' => $this->owner_user_id,
            'user_id' => $this->user_id,
            'inquiry_subject' => $this->inquiry_subject,
            'inquiry_message' => $this->inquiry_message,
            'tags' => $this->tags ?? [],
            'qualification' => $this->qualification ?? new \stdClass,
            'next_follow_up_at' => optional($this->next_follow_up_at)->toIso8601String(),
            'last_contacted_at' => optional($this->last_contacted_at)->toIso8601String(),
            'converted_at' => optional($this->converted_at)->toIso8601String(),
            'archived_at' => optional($this->archived_at)->toIso8601String(),
            'archive_reason' => $this->archive_reason,
            'kit_customer_id' => $this->kit_customer_id,
            'kit_lead_id' => $this->kit_lead_id,
            'kit_shared_at' => optional($this->kit_shared_at)->toIso8601String(),
            'display_name' => $this->displayName(),
            'created_at' => optional($this->created_at)->toIso8601String(),
            'updated_at' => optional($this->updated_at)->toIso8601String(),
            'companies' => $this->whenLoaded('companies', function () {
                return $this->companies->map(fn ($company) => [
                    'id' => $company->id,
                    'party_type' => $company::PARTY_TYPE,
                    'billing_party_id' => $company->billingPartyId(),
                    'name' => $company->name,
                    'role' => $company->pivot->role ?? null,
                    'title' => $company->pivot->title ?? null,
                    'is_primary' => (bool) ($company->pivot->is_primary ?? false),
                ]);
            }),
            'notes' => $this->whenLoaded('notes', function () {
                return $this->notes->map(fn ($n) => [
                    'id' => $n->id,
                    'content' => $n->content,
                    'created_by_user_id' => $n->created_by_user_id,
                    'created_at' => optional($n->created_at)->toIso8601String(),
                ]);
            }),
            'tasks' => $this->whenLoaded('tasks', function () {
                return $this->tasks->map(fn ($t) => [
                    'id' => $t->id,
                    'title' => $t->title,
                    'due_at' => optional($t->due_at)->toIso8601String(),
                    'status' => $t->status,
                    'assigned_to_user_id' => $t->assigned_to_user_id,
                    'snoozed_until' => optional($t->snoozed_until)->toIso8601String(),
                ]);
            }),
            'activities' => $this->whenLoaded('activities', function () {
                return $this->activities->map(fn ($a) => [
                    'id' => $a->id,
                    'type' => $a->type,
                    'description' => $a->description,
                    'made_at' => optional($a->made_at)->toIso8601String(),
                    'metadata' => $a->metadata,
                ]);
            }),
        ];
    }
}
