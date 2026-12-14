<?php

namespace app\utils;

class Format {

	// Échappement HTML
	public static function e($value): string {
		return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
	}

	// 160000 => "160 000 Ar"
	public static function ar($montant): string {
		return number_format((float) $montant, 0, ',', ' ') . ' Ar';
	}

	// 12.5 => "12,5"
	public static function nombre($n, int $dec = 2): string {
		$s = number_format((float) $n, $dec, ',', ' ');
		return $dec > 0 ? rtrim(rtrim($s, '0'), ',') : $s;
	}

	// "2026-12-01 07:30:00" => "01/12/2026 07:30"
	public static function dateHeure($dt): string {
		return $dt ? date('d/m/Y H:i', strtotime($dt)) : '';
	}

	// "2026-12-01" => "01/12/2026"
	public static function date($d): string {
		return $d ? date('d/m/Y', strtotime($d)) : '';
	}
}
