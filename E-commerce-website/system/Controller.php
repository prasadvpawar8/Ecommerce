<?php

namespace CodeIgniter;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Controller
{
    protected RequestInterface $request;
    protected ResponseInterface $response;
    protected LoggerInterface $logger;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        $this->request = $request;
        $this->response = $response;
        $this->logger = $logger;
    }
}
