<?php
namespace core;

use \src\Config;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class Controller {

    private ?Environment $twig = null;

    protected function redirect($url) {
        header("Location: ".$this->getBaseUrl().$url);
        exit;
    }

    private function getBaseUrl() {
        $base = (isset($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) == 'on') ? 'https://' : 'http://';
        $base .= $_SERVER['SERVER_NAME'];
        if($_SERVER['SERVER_PORT'] != '80') {
            $base .= ':'.$_SERVER['SERVER_PORT'];
        }
        $base .= Config::BASE_DIR;
        
        return $base;
    }

    private function getTwig(): Environment {
        if ($this->twig === null) {
            $loader = new FilesystemLoader(__DIR__.'/../src/views');
            $this->twig = new Environment($loader, [
                'cache' => false,
                'auto_reload' => true
            ]);
        }

        return $this->twig;
    }

    private function _render($folder, $viewName, $viewData = []) {
        if(file_exists('../src/views/'.$folder.'/'.$viewName.'.php')) {
            extract($viewData);
            $render = fn($vN, $vD = []) => $this->renderPartial($vN, $vD);
            $base = $this->getBaseUrl();
            require '../src/views/'.$folder.'/'.$viewName.'.php';
        }
    }

    private function renderPartial($viewName, $viewData = []) {
        $this->_render('partials', $viewName, $viewData);
    }

    public function render($viewName, $viewData = []) {
        $twigTemplate = 'pages/'.$viewName.'.twig';
        $twigTemplatePath = __DIR__.'/../src/views/'.$twigTemplate;

        if (file_exists($twigTemplatePath)) {
            $viewData['base'] = $this->getBaseUrl();
            echo $this->getTwig()->render($twigTemplate, $viewData);
            return;
        }

        $this->_render('pages', $viewName, $viewData);
    }

}
