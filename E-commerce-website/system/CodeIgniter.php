<?php

namespace CodeIgniter;

class CodeIgniter
{
    protected $config;

    public function __construct($config)
    {
        $this->config = $config;
    }

    public function run()
    {
        try {
            $router = new \CodeIgniter\Router\Router();
            $response = $router->handle();
            $this->respond($response);
        } catch (\Exception $e) {
            $this->handleError($e);
        }
    }

    protected function respond($response)
    {
        if ($response instanceof \CodeIgniter\HTTP\Response) {
            $response->send();
        } else {
            echo $response;
        }
    }

    protected function handleError($exception)
    {
        http_response_code(500);
        echo "Error: " . $exception->getMessage();
    }
}
