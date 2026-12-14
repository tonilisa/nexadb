<?php

declare(strict_types=1);

namespace nexadb\Controllers\Config;

use nexadb\Config;
use nexadb\Controllers\AbstractController;
use nexadb\Http\ServerRequest;
use nexadb\Message;
use nexadb\ResponseRenderer;
use nexadb\Template;

use function json_decode;

final class SetConfigController extends AbstractController
{
    /** @var Config */
    private $config;

    public function __construct(ResponseRenderer $response, Template $template, Config $config)
    {
        parent::__construct($response, $template);
        $this->config = $config;
    }

    public function __invoke(ServerRequest $request): void
    {
        /** @var string|null $key */
        $key = $request->getParsedBodyParam('key');
        /** @var string|null $value */
        $value = $request->getParsedBodyParam('value');

        if (! isset($key, $value)) {
            $this->response->setRequestStatus(false);
            $this->response->addJSON(['message' => Message::error()]);

            return;
        }

        $result = $this->config->setUserValue(null, $key, json_decode($value));

        if ($result === true) {
            return;
        }

        $this->response->setRequestStatus(false);
        $this->response->addJSON(['message' => $result]);
    }
}
