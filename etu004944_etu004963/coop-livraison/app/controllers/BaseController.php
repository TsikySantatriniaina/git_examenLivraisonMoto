<?php

namespace app\controllers;

use flight\Engine;

abstract class BaseController {

	protected Engine $app;

	public function __construct($app) {
		$this->app = $app;
	}

	// Assemble header + page + footer
	protected function page(string $view, array $data = [], string $title = 'Coopérative de livraison'): void {
		$this->app->render('layout/header', [ 'title' => $title ]);
		$this->app->render($view, $data);
		$this->app->render('layout/footer');
	}

	protected function post(string $key) {
		return $this->app->request()->data->$key;
	}

	protected function get(string $key) {
		return $this->app->request()->query->$key;
	}

	// Date 'YYYY-MM-DD' valide ou null
	protected function dateValide($valeur): ?string {
		$valeur = is_string($valeur) ? trim($valeur) : '';
		$d = \DateTime::createFromFormat('Y-m-d', $valeur);
		return ($d && $d->format('Y-m-d') === $valeur) ? $valeur : null;
	}
}
