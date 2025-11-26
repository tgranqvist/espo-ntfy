<?php

namespace Espo\Modules\TkjgNtfy\Services;

use Throwable;
use Espo\Core\Utils\Log;
use Espo\ORM\EntityManager;
use Espo\Entities\Integration;
use Espo\Core\Exceptions\Error;

class NtfyService {
    
    public function __construct(
        private Log $logger,
        private EntityManager $entityManager
    ) {
        $this->logger->debug('Created NtfyService');
    }

    public function send(string $topic, string $message, string $title = 'Espo Notification'): void
    {
        $integration = $this->getIntegrationEntity();
        $url = $integration->get('ntfyServer');
        $token = $integration->get('accessToken');

        if (!$url) {
            throw new Error('No URL given');
        }

        if (!$token) {
            throw new Error('No token given');
        }

        $payload = json_encode([
            'topic' => $topic,
            'title' => $title,
            'message' => $message
        ]);

        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token
            ],
            CURLOPT_POSTFIELDS => $payload,
        ]);

        $response = curl_exec($curl);
        $code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_errno($curl);
        $this->logger->error($response);
        curl_close($curl);

        if ($code && ($code < 200 || $code >= 300)) {
            $this->processError($code, $response);
        }

        if ($error && in_array($error, [CURLE_OPERATION_TIMEDOUT, CURLE_OPERATION_TIMEOUTED])) {
            throw new Error('ntfy sending timed out.');
        }
    }

    private function processError(int $code, string $body): void
    {
        try {
            $data = json_decode($body);
            $this->logger->error($data->error);
            $message = $data->error ?? null;
        }
        catch (Throwable $e) {
            $message = null;
        }

        if ($message) {
            $this->logger->error('ntfy sending error. Message: ' . $message);
        }

        throw new Error('ntfy sending error. Code: ' . $code);
    }

    private function getIntegrationEntity(): Integration
    {
        $entity = $this->entityManager->getEntityById(Integration::ENTITY_TYPE, 'ntfy');
        if (!$entity || !$entity->get('enabled')) {
            throw new Error("Twilio integration is not enabled");
        }

        return $entity;
    }
}