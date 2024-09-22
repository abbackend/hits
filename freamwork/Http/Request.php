<?php

namespace Hits\Http;

class Request
{
    private ?string $uri = null;
    private ?string $method = null;
    private array $content = [];

    private function __construct(
        private array $request, 
        private array $query, 
        private array $files, 
        private array $cookies, 
        private array $server
    ) {
        $this->bootRequest();
    }

    /**
     * Create a new Illuminate HTTP request from server variables.
     *
     * @return static
     */
    public static function capture(): self
    {
        return new static($_POST, $_GET, $_FILES, $_COOKIE, $_SERVER);
    }

    public function bootRequest(): void
    {
        $this->method = strtoupper($this->server['REQUEST_METHOD']);
        $url = parse_url($this->server['REQUEST_URI']);

        $this->uri = $url['path'] ?? null;
        $content = json_decode(file_get_contents('php://input'), true);
        if (!is_null($content)) {
            $this->content = $content;    
        }

        $this->request = array_merge($this->request, $this->content);
    }

    public function getUri(): ?string
    {
        return $this->uri;
    }

    public function getMethod(): ?string
    {
        return $this->method;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        if ($this->method == 'GET') {
            $target = $this->query;
        } else {
            $target = $this->request;
        }

        return  $target[$key] ?? $default;
    }

    public function all(): array
    {
        return $this->method == 'GET' ? $this->query : $this->request;
    }
}