<?php

declare(strict_types=1);

namespace nexadb\Controllers\Server\Status\Processes;

use nexadb\Controllers\Server\Status\AbstractController;
use nexadb\DatabaseInterface;
use nexadb\Http\ServerRequest;
use nexadb\Message;
use nexadb\ResponseRenderer;
use nexadb\Server\Status\Data;
use nexadb\Template;

use function __;

final class KillController extends AbstractController
{
    /** @var DatabaseInterface */
    private $dbi;

    public function __construct(ResponseRenderer $response, Template $template, Data $data, DatabaseInterface $dbi)
    {
        parent::__construct($response, $template, $data);
        $this->dbi = $dbi;
    }

    /**
     * @param array $params Request parameters
     */
    public function __invoke(ServerRequest $request, array $params): void
    {
        if (! $this->response->isAjax()) {
            return;
        }

        $kill = (int) $params['id'];
        $query = $this->dbi->getKillQuery($kill);

        if ($this->dbi->tryQuery($query)) {
            $message = Message::success(
                __('Thread %s was successfully killed.')
            );
            $this->response->setRequestStatus(true);
        } else {
            $message = Message::error(
                __(
                    'nexadb was unable to kill thread %s. It probably has already been closed.'
                )
            );
            $this->response->setRequestStatus(false);
        }

        $message->addParam($kill);

        $this->response->addJSON(['message' => $message]);
    }
}
