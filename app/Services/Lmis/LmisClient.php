<?php

namespace App\Services\Lmis;

use App\Models\SiteSetting;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Throwable;

class LmisClient
{
    public function health(): void
    {
        $this->partnerRequest('get', '/api/v1/health');
    }

    /**
     * @param  array{page?: int, limit?: int, q?: string}  $query
     * @return array{learners: list<array<string, mixed>>, total: int, page: int, limit: int}
     */
    public function listLearners(array $query = []): array
    {
        $json = $this->partnerRequest('get', '/api/v1/integrations/partner/learners', $query);

        if (! ($json['success'] ?? false)) {
            $code = is_string($json['code'] ?? null) ? $json['code'] : 'LMIS_LIST_FAILED';
            throw new LmisRequestException(
                $code === 'INSTITUTION_NOT_CONFIGURED'
                    ? 'LMIS partner institution is not configured.'
                    : 'LMIS learner list failed.',
                0,
                $code
            );
        }

        $learners = is_array($json['learners'] ?? null) ? $json['learners'] : [];

        return [
            'learners' => array_values(array_filter($learners, 'is_array')),
            'total' => (int) ($json['total'] ?? 0),
            'page' => (int) ($json['page'] ?? ($query['page'] ?? 1)),
            'limit' => (int) ($json['limit'] ?? ($query['limit'] ?? 10)),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function getLearner(string $id): array
    {
        $json = $this->partnerRequest(
            'get',
            '/api/v1/integrations/partner/learners/'.rawurlencode($id)
        );

        if (! ($json['success'] ?? false)) {
            $code = is_string($json['code'] ?? null) ? $json['code'] : 'LEARNER_NOT_FOUND';
            throw new LmisRequestException(
                $code === 'LEARNER_NOT_FOUND' ? 'Learner not found in LMIS.' : 'LMIS learner fetch failed.',
                $code === 'LEARNER_NOT_FOUND' ? 404 : 0,
                $code
            );
        }

        $learner = is_array($json['learner'] ?? null) ? $json['learner'] : [];
        if ($learner === []) {
            throw new LmisRequestException('LMIS returned no learner payload.', 0, 'EMPTY_LEARNER');
        }

        return $learner;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function listAcademyCourses(): array
    {
        $json = $this->partnerRequest('get', '/api/v1/integrations/partner/academy-courses');

        if (! ($json['success'] ?? false)) {
            $code = is_string($json['code'] ?? null) ? $json['code'] : 'LMIS_ACADEMY_FAILED';
            throw new LmisRequestException(
                $code === 'INSTITUTION_NOT_CONFIGURED'
                    ? 'LMIS partner institution is not configured.'
                    : 'LMIS academy list failed.',
                0,
                $code
            );
        }

        $courses = is_array($json['courses'] ?? null) ? $json['courses'] : [];

        return array_values(array_filter($courses, 'is_array'));
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function listProgrammes(array $query = []): array
    {
        $json = $this->partnerRequest('get', '/api/v1/integrations/partner/programmes', $query);

        if (! ($json['success'] ?? false)) {
            $code = is_string($json['code'] ?? null) ? $json['code'] : 'LMIS_PROGRAMMES_FAILED';
            throw new LmisRequestException(
                $code === 'INSTITUTION_NOT_CONFIGURED'
                    ? 'LMIS partner institution is not configured.'
                    : 'LMIS programmes list failed.',
                0,
                $code
            );
        }

        $programmes = is_array($json['programmes'] ?? null) ? $json['programmes'] : [];

        return array_values(array_filter($programmes, 'is_array'));
    }

    public function isPartnerConfigured(): bool
    {
        return filled(config('lmis.base_url')) && filled(config('lmis.m2m_token'));
    }

    /**
     * Create (or idempotently return) a learner in LMIS via partner M2M.
     *
     * @param  array<string, mixed>  $payload
     * @return array{id: string, student_number?: string|null}
     */
    public function createLearner(array $payload): array
    {
        $json = $this->partnerRequest('post', '/api/v1/integrations/partner/learners', $payload);

        if (! ($json['success'] ?? false)) {
            $code = is_string($json['code'] ?? null) ? $json['code'] : 'LMIS_CREATE_LEARNER_FAILED';
            throw new LmisRequestException(
                is_string($json['message'] ?? null) && $json['message'] !== ''
                    ? $json['message']
                    : 'LMIS learner create failed.',
                0,
                $code
            );
        }

        $learner = is_array($json['learner'] ?? null) ? $json['learner'] : [];
        $id = isset($learner['id']) ? (string) $learner['id'] : '';
        if ($id === '') {
            throw new LmisRequestException('LMIS returned no learner id.', 0, 'EMPTY_LEARNER_ID');
        }

        return [
            'id' => $id,
            'student_number' => isset($learner['student_number']) ? (string) $learner['student_number'] : null,
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function createProgramme(array $payload): array
    {
        $data = $this->settingsRequest('post', '/api/programmes', $payload);

        return is_array($data) ? $data : [];
    }

    /**
     * Partner M2M request (env token). Prefer this for learners SoT.
     *
     * @param  array<string, mixed>|null  $queryOrBody
     * @return array<string, mixed>
     */
    private function partnerRequest(string $method, string $path, ?array $queryOrBody = null): array
    {
        $baseUrl = (string) config('lmis.base_url');
        $token = (string) config('lmis.m2m_token');

        if ($baseUrl === '') {
            throw new LmisRequestException('LMIS base URL is not configured.', 0, 'LMIS_BASE_URL_MISSING');
        }
        if ($token === '') {
            throw new LmisRequestException('LMIS M2M token is not configured.', 0, 'LMIS_M2M_TOKEN_MISSING');
        }

        $timeout = $method === 'get'
            ? min(8, (int) config('lmis.timeout', 10))
            : (int) config('lmis.timeout', 10);

        $pending = Http::baseUrl($baseUrl)
            ->acceptJson()
            ->asJson()
            ->withToken($token)
            ->timeout($timeout)
            ->connectTimeout((int) config('lmis.connect_timeout', 5));

        try {
            $response = $method === 'post'
                ? $pending->post($path, $queryOrBody ?? [])
                : $pending->get($path, $queryOrBody ?? []);
        } catch (ConnectionException $e) {
            throw new LmisRequestException('LMIS is unreachable.', 0, 'LMIS_UNREACHABLE', $e);
        } catch (Throwable $e) {
            throw new LmisRequestException('LMIS request failed.', 0, 'LMIS_REQUEST_FAILED', $e);
        }

        $json = $response->json();
        $json = is_array($json) ? $json : [];

        if (! $response->successful()) {
            $code = is_string($json['code'] ?? null) ? $json['code'] : null;
            $message = is_string($json['message'] ?? null) && $json['message'] !== ''
                ? $json['message']
                : 'LMIS returned HTTP '.$response->status();

            throw new LmisRequestException($message, $response->status(), $code);
        }

        return $json;
    }

    /**
     * Legacy SiteSetting-backed request (programme outbox / settings UI).
     *
     * @param  array<string, mixed>|null  $payload
     * @return array<string, mixed>|null
     */
    private function settingsRequest(string $method, string $path, ?array $payload = null): ?array
    {
        $settings = SiteSetting::current();
        $baseUrl = rtrim((string) ($settings->lmis_base_url ?: config('lmis.base_url')), '/');

        if ($baseUrl === '') {
            throw new LmisRequestException('LMIS base URL is not configured.');
        }

        $pending = Http::baseUrl($baseUrl)
            ->acceptJson()
            ->asJson()
            ->timeout((int) config('lmis.timeout', 10))
            ->connectTimeout((int) config('lmis.connect_timeout', 5));

        $token = $settings->lmis_api_token;
        if (is_string($token) && $token !== '') {
            $pending = $pending->withToken($token);
        }

        try {
            $response = $method === 'post'
                ? $pending->post($path, $payload ?? [])
                : $pending->get($path);
        } catch (ConnectionException $e) {
            throw new LmisRequestException('LMIS is unreachable: '.$e->getMessage(), 0, null, $e);
        } catch (Throwable $e) {
            throw new LmisRequestException('LMIS request failed: '.$e->getMessage(), 0, null, $e);
        }

        if (! $response->successful()) {
            $body = trim((string) $response->body());
            $snippet = $body !== '' ? mb_substr($body, 0, 240) : $response->reason();
            throw new LmisRequestException(
                'LMIS returned HTTP '.$response->status().($snippet !== '' ? ': '.$snippet : '')
            );
        }

        $json = $response->json();

        return is_array($json) ? $json : null;
    }
}
