<?php

class Controller {

    protected function model(string $model) {
        require_once "models/$model.php";
        return new $model();
    }

    protected function view(string $view, array $data = []) {
        extract($data);
        require "views/$view.php";
    }
}

?>
