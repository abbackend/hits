<?php

namespace Hits\Http;

class Response
{
    protected array $headers = [];
    protected mixed $content = '';

    /**
     * Create a new HTTP response.
     *
     * @param  mixed  $content
     * @param  int  $status
     * @param  array  $headers
     * @return void
     *
     * @throws \InvalidArgumentException
     */
    public function __construct(mixed $content = '', protected int $status = 200, array $headers = [])
    {
        $this->setHeaders($headers);
        $this->setContent($content);
    }

    protected function setHeaders(array $headers): void
    {
        foreach ($headers as $key => $value) {
            $this->header($key, $value);
        }
    }

    /**
     * Set the content
     * 
     * @param mixed $content
     * @return static
     */
    public function setContent(mixed $content): static
    {
        $this->content = $content;
        if (!is_array($content)) {
            $this->content = [
                'message' => $content
            ];
        }

        return $this;
    }

    /**
     * Set the header
     * 
     * @param string $key
     * @param string $value
     * @return static
     */
    public function header(string $key, string $value): static
    {
        $this->headers[$key] = $value;
        return $this;
    }

    public function build()
    {
        http_response_code($this->status);
        foreach ($this->headers as $key => $value) {
            header("{$key}: {$value}");
        }

        echo json_encode($this->content);
    }
}
