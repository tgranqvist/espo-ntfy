<?php

namespace Espo\Modules\TkjgNtfy;

use Espo\Core\Binding\BindingProcessor;
use Espo\Core\Binding\Binder;

class Binding implements BindingProcessor
{
    public function process(Binder $binder): void
    {
        $binder->bindService('Espo\\Modules\\TkjgNtfy\\Services\\NtfyService', 'ntfyService');
    }
}