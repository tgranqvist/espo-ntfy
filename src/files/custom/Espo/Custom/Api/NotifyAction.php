<?php

namespace Espo\Custom\Api;

use Espo\Core\Api\Action;
use Espo\Core\Api\Request;
use Espo\Core\Api\Response;
use Espo\Core\Api\ResponseComposer;

use Espo\Modules\TkjgNtfy\Services\NtfyService;

class NotifyAction implements Action
{

    public function __construct(
        private NtfyService $ntfy
    ) {}

    public function process(Request $request): Response
    {
        $this->ntfy->send("Espo", "Testing, 123", "Testing from Espo CRM");

        return ResponseComposer::json("ok");
    }
}