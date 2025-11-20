<?php

namespace CodeIgniter\HTTP;

class Response implements ResponseInterface
{
    protected $statusCode = 200;
    protected $body = '';
    protected $headers = [];

    public function setStatusCode($code)
    {
        $this->statusCode = $code;
        return $this;
    }

    public function setBody($body)
    {
        $this->body = $body;
        return $this;
    }

    public function send()
    {
        http_response_code($this->statusCode);
        foreach ($this->headers as $name => $value) {
            header("{$name}: {$value}");
        }
        echo $this->body;
    }
}
