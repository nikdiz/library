<?

class Router
{
    private array $routes = [];
    private string $uri;
    private string $method;

    public function __construct()
    {
        $this->uri = trim(parse_url($_SERVER['REQUEST_URI'])['path'], "/");
        $this->method = isset($_POST["_method"]) ? prep($_POST["_method"]) : strtoupper($_SERVER['REQUEST_METHOD']);
    }

    private function add($uri, $controller, $method)
    {
        $this->routes[] = [
            'uri' => $uri,
            'method' => $method,
            'controller' => $controller
        ];
    }

    function get($uri, $controller)
    {
        $this->add($uri, $controller, "GET");
    }

    function post($uri, $controller)
    {
        $this->add($uri, $controller, "POST");
    }

    public function put($uri, $controller): void
    {
        $this->add(
            uri: $uri,
            controller: $controller,
            method: 'PUT'
        );
    }

    public function patch($uri, $controller): void
    {
        $this->add(
            uri: $uri,
            controller: $controller,
            method: 'PATCH'
        );
    }

    public function delete($uri, $controller): void
    {
        $this->add(
            uri: $uri,
            controller: $controller,
            method: 'DELETE'
        );
    }

    function match()
    {
        $isMatch = false;

        foreach ($this->routes as $route) {
            if (
                $route['uri'] == $this->uri
                && $route['method'] == $this->method
                && file_exists($route['controller'])
            ) {
                require_once($route['controller']);
                $isMatch = true;
                break;
            }
        }

        if (!$isMatch) {
            abort();
        }
        ;
    }


}