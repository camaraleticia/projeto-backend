<?php
namespace Src\Core;

class Request {
    public string $method;
    public string $path;
    public array $query = [];
    public $body;
    public array $headers = [];

    public function __construct() {
        $this->method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        // remove querystring
        $parts = explode('?', $uri, 2);
        $this->path = rtrim($parts[0], '/') ?: '/';
        $this->query = $_GET;
        $this->headers = getallheaders() ?: [];
        $this->body = null;
        // tenta decodificar JSON do body (para POST/PUT/PATCH)
        $input = file_get_contents('php://input');
        if ($input) {
            $decoded = json_decode($input, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $this->body = $decoded;
            } else {
                // se não for JSON, mantém raw
                $this->body = $input;
            }
        }
    }
}