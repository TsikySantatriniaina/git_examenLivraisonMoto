<?php

namespace app\controllers;

class HomeController extends BaseController {

	public function accueil() {
		$this->page('accueil', [], 'Accueil - Coopérative de livraison');
	}
}
