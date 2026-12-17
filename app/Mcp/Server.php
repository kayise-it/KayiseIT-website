<?php

namespace App\Mcp;

use App\Services\Mcp\CatalogReader;
use App\Services\Mcp\ClientWriter;
use App\Services\Mcp\CommissionExport;
use App\Services\Mcp\StaffMessenger;
use App\Services\Mcp\StaffWriter;
use App\Services\Reports\ClientReport;
use App\Services\Reports\StaffReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class Server
{
    public function __construct(
        private CatalogReader $catalog,
        private StaffReport $staffReport,
        private ClientReport $clientReport,
        private ClientWriter $clients,
        private StaffWriter $staff,
        private StaffMessenger $mail,
        private CommissionExport $commission,
    ) {
    }

    public function http(Request $request): Response
    {
        if ($request->isMethod('GET')) {
            return response()->json([
                'message' => 'POST JSON-RPC to this URL.',
            ], 405, ['Allow' => 'POST']);
        }

        if (! $request->isMethod('POST')) {
            return response()->json(['message' => 'Method not allowed.'], 405);
        }

        $actor = $this->authenticate($request);
        if ($actor instanceof Response) {
            return $actor;
        }

        $payload = json_decode($request->getContent(), true);
        if (! is_array($payload)) {
            return $this->jsonRpc(null, null, -32700, 'Parse error');
        }

        if (array_is_list($payload)) {
            $responses = [];
            foreach ($payload as $message) {
                $one = $this->dispatch(is_array($message) ? $message : [], $request, $actor);
                if ($one !== null) {
                    $responses[] = $one;
                }
            }

            return $responses === []
                ? response('', 202)
                : response()->json($responses);
        }

        $result = $this->dispatch($payload, $request, $actor);
        if ($result === null) {
            return response('', 202);
        }

        return response()->json($result);
    }

    /**
     * @param  array<string, mixed>  $message
     * @return array<string, mixed>|null
     */
    private function dispatch(array $message, Request $request, Actor $actor): ?array
    {
        $id = $message['id'] ?? null;
        $method = $message['method'] ?? null;
        if (! is_string($method) || ($message['jsonrpc'] ?? null) !== '2.0') {
            return $this->errorBody($id, -32600, 'Invalid Request');
        }

        if (! array_key_exists('id', $message)) {
            return null;
        }

        $params = is_array($message['params'] ?? null) ? $message['params'] : [];

        try {
            $result = match ($method) {
                'initialize' => $this->initialize($request, $params),
                'ping' => new \stdClass,
                'tools/list' => ['tools' => $this->visibleTools($actor)],
                'tools/call' => $this->callTool($actor, $params),
                'resources/list' => ['resources' => []],
                'prompts/list' => ['prompts' => []],
                default => throw new ToolException('Method not found', -32601),
            };
        } catch (ToolException $e) {
            $code = $e->getCode() === -32601 ? -32601 : -32602;

            return $this->errorBody($id, $code, $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return $this->errorBody($id, -32603, 'Internal error');
        }

        return [
            'jsonrpc' => '2.0',
            'id' => $id,
            'result' => $result,
        ];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    private function initialize(Request $request, array $params): array
    {
        $offered = config('mcp.protocol_versions', []);
        $requested = (string) ($params['protocolVersion'] ?? '');
        $version = in_array($requested, $offered, true) ? $requested : (string) config('mcp.protocol_version');

        return [
            'protocolVersion' => $version,
            'capabilities' => [
                'tools' => ['listChanged' => false],
            ],
            'serverInfo' => [
                'name' => 'kayise-it',
                'version' => '1.0.0',
            ],
            'environment' => app()->environment(),
            'app_url' => rtrim($request->getSchemeAndHttpHost(), '/'),
            'instructions' => 'Use the tool results as the figures. Compliant staff means all three document flags are true. Money fields are ZAR and are not interchangeable. environment and app_url name which copy of KAYISE IT answered.',
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function visibleTools(Actor $actor): array
    {
        $visible = [];
        foreach ($this->tools() as $tool) {
            if (! $actor->allows($tool['ability'])) {
                continue;
            }
            unset($tool['ability']);
            $visible[] = $tool;
        }

        return $visible;
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    private function callTool(Actor $actor, array $params): array
    {
        $name = (string) ($params['name'] ?? '');
        $args = is_array($params['arguments'] ?? null) ? $params['arguments'] : [];
        $tool = collect($this->tools())->firstWhere('name', $name);
        if (! $tool) {
            throw new ToolException('Unknown tool.');
        }
        if (! $actor->allows($tool['ability'])) {
            throw new ToolException('Forbidden.');
        }

        $payload = $this->cached($actor, $name, $args, fn () => $this->run($name, $actor, $args));

        return [
            'content' => [[
                'type' => 'text',
                'text' => json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            ]],
            'structuredContent' => $payload,
            'isError' => false,
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function run(string $name, Actor $actor, array $args): array
    {
        $page = max((int) ($args['page'] ?? 1), 1);
        $perPage = min(max((int) ($args['per_page'] ?? 15), 1), 50);

        return match ($name) {
            'catalog_services' => $this->catalog->services($args['slug'] ?? null, $page, $perPage),
            'catalog_programs' => $this->catalog->programs($args['status'] ?? null, $page, $perPage),
            'catalog_case_studies' => $this->catalog->caseStudies($args['slug'] ?? null, $page, $perPage),
            'staff_report' => $this->staffReport->report($actor, $args),
            'staff_performance' => $this->staffReport->performance($actor, $args),
            'client_report' => $this->clientReport->report($args),
            'client_create' => $this->clients->create($actor, $args),
            'client_update' => $this->clients->update($actor, $args),
            'client_archive' => $this->clients->archive($actor, $args),
            'staff_create' => $this->staff->create($actor, $args),
            'staff_update' => $this->staff->update($actor, $args),
            'staff_email' => $this->mail->send($actor, $args),
            'commission_export' => $this->commission->export($actor, $args),
            'commission_create_deal' => $this->commission->createDeal($actor, $args),
            'commission_apply_payment' => $this->commission->applyPayment($actor, $args),
            'commission_cancel_deal' => $this->commission->cancelDeal($actor, $args),
            default => throw new ToolException('Unknown tool.'),
        };
    }

    /**
     * @param  array<string, mixed>  $args
     * @param  callable(): array<string, mixed>  $write
     * @return array<string, mixed>
     */
    private function cached(Actor $actor, string $name, array $args, callable $write): array
    {
        $key = trim((string) ($args['idempotency_key'] ?? ''));
        $writing = in_array($name, [
            'client_create', 'client_update', 'client_archive',
            'staff_create', 'staff_update', 'staff_email',
            'commission_create_deal', 'commission_apply_payment', 'commission_cancel_deal',
        ], true);
        if ($key === '' || ! $writing || empty($args['confirmed'])) {
            return $write();
        }

        $cacheKey = 'mcp:idem:'.$actor->user->id.':'.$name.':'.sha1($key);

        $existing = Cache::get($cacheKey);
        if (is_array($existing)) {
            $existing['idempotent_replay'] = true;

            return $existing;
        }

        $result = $write();
        Cache::put($cacheKey, $result, now()->addDay());

        return $result;
    }

    private function authenticate(Request $request): Actor|Response
    {
        $header = (string) $request->header('Authorization', '');
        if (! preg_match('/^Bearer\s+(\S+)$/i', $header, $matches)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $token = PersonalAccessToken::findToken($matches[1]);
        if (! $token || ! $token->tokenable) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $token->forceFill(['last_used_at' => now()])->save();
        $token->tokenable->withAccessToken($token);

        return Actor::fromToken($token);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function tools(): array
    {
        $page = [
            'type' => 'object',
            'properties' => [
                'page' => ['type' => 'integer', 'minimum' => 1],
                'per_page' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 50],
            ],
        ];

        return [
            $this->tool('catalog_services', 'catalog:read', 'List public services, or one service when slug is set.', $this->with($page, [
                'slug' => ['type' => 'string'],
            ])),
            $this->tool('catalog_programs', 'catalog:read', 'List active programmes from LMIS. status may be enquiry, running, or recruiting.', $this->with($page, [
                'status' => ['type' => 'string', 'enum' => ['enquiry', 'running', 'recruiting']],
            ])),
            $this->tool('catalog_case_studies', 'catalog:read', 'List published case studies, or one when slug is set.', $this->with($page, [
                'slug' => ['type' => 'string'],
            ])),
            $this->tool('staff_report', 'staff:read', 'Staff report. scope=all lists approved staff. scope=one needs id. scope=compliant lists staff whose three document flags are true. Results omit ID numbers, dates of birth, addresses, personal email, and document files.', [
                'type' => 'object',
                'properties' => [
                    'scope' => ['type' => 'string', 'enum' => ['all', 'one', 'compliant']],
                    'id' => ['type' => 'integer'],
                    'include_pending' => ['type' => 'boolean'],
                    'page' => ['type' => 'integer'],
                    'per_page' => ['type' => 'integer'],
                ],
            ]),
            $this->tool('staff_performance', 'staff:read', 'Pipeline and task counts, plus a payable total. For the commission feature KAYISE OS must display, call commission_export instead of calculating commission here.', [
                'type' => 'object',
                'properties' => [
                    'scope' => ['type' => 'string', 'enum' => ['one', 'all']],
                    'user_id' => ['type' => 'integer'],
                ],
            ]),
            $this->tool('client_report', 'crm:read', 'Client and lead report. Pass id for one person. Filters: status, pipeline_status, owner_user_id, q.', $this->with($page, [
                'id' => ['type' => 'integer'],
                'status' => ['type' => 'string', 'enum' => ['lead', 'client']],
                'pipeline_status' => ['type' => 'string', 'enum' => ['new', 'contacted', 'qualified', 'won', 'lost', 'archived']],
                'owner_user_id' => ['type' => 'integer'],
                'q' => ['type' => 'string'],
            ])),
            $this->tool('client_create', 'crm:write', 'Create a lead or client. The first call previews. confirmed=true writes. Idempotency key optional.', $this->clientFields(false)),
            $this->tool('client_update', 'crm:write', 'Update a client by id. Preview unless confirmed=true.', $this->clientFields(true)),
            $this->tool('client_archive', 'crm:write', 'Archive a client by id. Preview unless confirmed=true.', [
                'type' => 'object',
                'properties' => [
                    'id' => ['type' => 'integer'],
                    'reason' => ['type' => 'string'],
                    'confirmed' => ['type' => 'boolean'],
                    'idempotency_key' => ['type' => 'string'],
                ],
                'required' => ['id'],
            ]),
            $this->tool('staff_create', 'staff:write', 'Add a staff member. Preview unless confirmed=true. Work email is generated from the first name. Superadmin additions are approved immediately.', $this->staffFields(false)),
            $this->tool('staff_update', 'staff:write', 'Change staff profile fields by id. Preview unless confirmed=true. Does not return ID number, date of birth, address, or personal email.', $this->staffFields(true)),
            $this->tool('commission_export', 'crm:read', 'Authoritative KAYISE IT commission export. KAYISE OS must replace its commission feature with this payload (plan, summaries, deals, events). Do not recalculate rates in OS. Optional user_id limits the export to one person. Page with page and per_page until meta.total is covered.', $this->with($page, [
                'user_id' => ['type' => 'integer'],
                'customer_id' => ['type' => 'integer'],
                'deal_id' => ['type' => 'integer'],
                'deal_type' => ['type' => 'string', 'enum' => ['new_client', 'upsell', 'recurring', 'strategic']],
                'status' => ['type' => 'string'],
            ])),
            $this->tool('commission_create_deal', 'crm:write', 'Create a commission deal on KAYISE IT. Preview unless confirmed=true. OS replaces its local deal with the saved payload.', [
                'type' => 'object',
                'required' => ['customer_id', 'revenue_ex_vat', 'delivery_cost'],
                'properties' => [
                    'customer_id' => ['type' => 'integer'],
                    'revenue_ex_vat' => ['type' => 'number'],
                    'delivery_cost' => ['type' => 'number'],
                    'gross_profit' => ['type' => 'number'],
                    'amount_invoiced' => ['type' => 'number'],
                    'deal_type' => ['type' => 'string', 'enum' => ['new_client', 'upsell', 'recurring', 'strategic']],
                    'attribution_mode' => ['type' => 'string', 'enum' => ['solo', 'split']],
                    'originator_user_id' => ['type' => 'integer'],
                    'closer_user_id' => ['type' => 'integer'],
                    'strategic_rate' => ['type' => 'number'],
                    'recurring_month' => ['type' => 'integer'],
                    'baseline_monthly_gp' => ['type' => 'number'],
                    'title' => ['type' => 'string'],
                    'kit_invoice_id' => ['type' => 'string'],
                    'external_reference' => ['type' => 'string'],
                    'deal_date' => ['type' => 'string'],
                    'notes' => ['type' => 'string'],
                    'confirmed' => ['type' => 'boolean'],
                    'idempotency_key' => ['type' => 'string'],
                ],
            ]),
            $this->tool('commission_apply_payment', 'crm:write', 'Apply collected cash to a deal. Preview unless confirmed=true. The result replaces that deal in KAYISE OS, including payable events.', [
                'type' => 'object',
                'required' => ['id', 'payment_amount'],
                'properties' => [
                    'id' => ['type' => 'integer'],
                    'payment_amount' => ['type' => 'number'],
                    'payment_reference' => ['type' => 'string'],
                    'earned_at' => ['type' => 'string'],
                    'confirmed' => ['type' => 'boolean'],
                    'idempotency_key' => ['type' => 'string'],
                ],
            ]),
            $this->tool('commission_cancel_deal', 'crm:write', 'Cancel a deal and claw back payable commission. Preview unless confirmed=true. KAYISE OS must drop the old payable amounts.', [
                'type' => 'object',
                'required' => ['id'],
                'properties' => [
                    'id' => ['type' => 'integer'],
                    'confirmed' => ['type' => 'boolean'],
                    'idempotency_key' => ['type' => 'string'],
                ],
            ]),
            $this->tool('staff_email', 'staff:write', 'Email one staff member at their work address. template is activation or onboarding. Preview unless confirmed=true.', [
                'type' => 'object',
                'properties' => [
                    'id' => ['type' => 'integer'],
                    'template' => ['type' => 'string', 'enum' => ['activation', 'onboarding']],
                    'confirmed' => ['type' => 'boolean'],
                    'idempotency_key' => ['type' => 'string'],
                ],
                'required' => ['id', 'template'],
            ]),
        ];
    }

    /**
     * @param  array<string, mixed>  $schema
     * @return array<string, mixed>
     */
    private function tool(string $name, string $ability, string $description, array $schema): array
    {
        return [
            'name' => $name,
            'description' => $description,
            'ability' => $ability,
            'inputSchema' => $schema,
        ];
    }

    /**
     * @param  array<string, mixed>  $base
     * @param  array<string, mixed>  $properties
     * @return array<string, mixed>
     */
    private function with(array $base, array $properties): array
    {
        $base['properties'] = array_merge($base['properties'], $properties);

        return $base;
    }

    /**
     * @return array<string, mixed>
     */
    private function clientFields(bool $withId): array
    {
        $properties = [
            'first_name' => ['type' => 'string'],
            'last_name' => ['type' => 'string'],
            'email' => ['type' => 'string'],
            'phone' => ['type' => 'string'],
            'company' => ['type' => 'string'],
            'address' => ['type' => 'string'],
            'province' => ['type' => 'string'],
            'title' => ['type' => 'string'],
            'industry' => ['type' => 'string'],
            'lead_source' => ['type' => 'string'],
            'status' => ['type' => 'string', 'enum' => ['lead', 'client']],
            'pipeline_status' => ['type' => 'string', 'enum' => ['new', 'contacted', 'qualified', 'won', 'lost', 'archived']],
            'stage' => ['type' => 'string'],
            'priority' => ['type' => 'string', 'enum' => ['low', 'medium', 'high']],
            'expected_value' => ['type' => 'number'],
            'owner_user_id' => ['type' => 'integer'],
            'next_follow_up_at' => ['type' => 'string'],
            'tags' => ['type' => 'array', 'items' => ['type' => 'string']],
            'confirmed' => ['type' => 'boolean'],
            'idempotency_key' => ['type' => 'string'],
        ];
        $required = ['first_name', 'email'];
        if ($withId) {
            $properties = ['id' => ['type' => 'integer']] + $properties;
            $required = ['id'];
        }

        return ['type' => 'object', 'properties' => $properties, 'required' => $required];
    }

    /**
     * @return array<string, mixed>
     */
    private function staffFields(bool $withId): array
    {
        $properties = [
            'first_name' => ['type' => 'string'],
            'last_name' => ['type' => 'string'],
            'phone' => ['type' => 'string'],
            'address' => ['type' => 'string'],
            'province' => ['type' => 'string'],
            'personal_email' => ['type' => 'string'],
            'job_title_id' => ['type' => 'integer'],
            'manager_id' => ['type' => 'integer'],
            'ID_number' => ['type' => 'string'],
            'date_of_birth' => ['type' => 'string'],
            'id_verifi_doc' => ['type' => 'boolean'],
            'proof_address_verifi_doc' => ['type' => 'boolean'],
            'bank_confi_verifi' => ['type' => 'boolean'],
            'confirmed' => ['type' => 'boolean'],
            'idempotency_key' => ['type' => 'string'],
        ];
        $required = ['first_name', 'last_name', 'phone', 'address', 'province'];
        if ($withId) {
            $properties = ['id' => ['type' => 'integer']] + $properties;
            $required = ['id'];
        }

        return ['type' => 'object', 'properties' => $properties, 'required' => $required];
    }

    private function jsonRpc(mixed $id, mixed $result, int $code, string $message): Response
    {
        return response()->json($this->errorBody($id, $code, $message));
    }

    /**
     * @return array<string, mixed>
     */
    private function errorBody(mixed $id, int $code, string $message): array
    {
        return [
            'jsonrpc' => '2.0',
            'id' => $id,
            'error' => ['code' => $code, 'message' => $message],
        ];
    }
}
