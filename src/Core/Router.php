<?php
namespace Src\Core;

class Router {
    private Request $request;
    private Response $response;
    private array $routes = [];

    public function __construct(Request $request, Response $response) {
        $this->request = $request;
        $this->response = $response;
    }

    public function add(string $method, string $path, $handler) {
        $this->routes[] = ['method' => strtoupper($method), 'path' => $this->normalize($path), 'handler' => $handler];
    }

    public function get(string $path, $handler) { $this->add('GET', $path, $handler); }
    public function post(string $path, $handler) { $this->add('POST', $path, $handler); }
    public function put(string $path, $handler) { $this->add('PUT', $path, $handler); }
    public function patch(string $path, $handler) { $this->add('PATCH', $path, $handler); }
    public function delete(string $path, $handler) { $this->add('DELETE', $path, $handler); }

    private function normalize(string $path): string {
        $p = rtrim($path, '/');
        return $p === '' ? '/' : $p;
    }

    public function run() {
        $reqMethod = $this->request->method;
        $reqPath = $this->normalize($this->request->path);

        foreach ($this->routes as $route) {
            $params = [];
            $pattern = preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', function($m) {
                return '(?P<' . $m[1] . '>[0-9]+)';
            }, $route['path']);
            $pattern = '#^' . $pattern . '$#';

            if ($route['method'] !== $reqMethod) continue;
            if (preg_match($pattern, $reqPath, $matches)) {
                // extrai params nomeados
                foreach ($matches as $k => $v) {
                    if (!is_int($k)) $params[$k] = $v;
                }
                // chama handler
                try {
                    $handler = $route['handler'];
                    call_user_func($handler, $this->request, $this->response, $params);
                } catch (\Throwable $e) {
                    $this->response->json(['error' => 'Server error', 'message' => $e->getMessage()], 500);
                }
                return;
            }
        }

        // se chegar aqui: rota não encontrada ou método não permitido
        // verificar se existe a mesma rota para outro método -> 405
        foreach ($this->routes as $route) {
            $pattern = preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', function($m) {
                return '(?P<' . $m[1] . '>[0-9]+)';
            }, $route['path']);
            $pattern = '#^' . $pattern . '$#';
            if (preg_match($pattern, $reqPath)) {
                $this->response->json(['error' => 'Method Not Allowed'], 405);
                return;
            }
        }

        $this->response->json(['error' => 'Not Found'], 404);
    }
}