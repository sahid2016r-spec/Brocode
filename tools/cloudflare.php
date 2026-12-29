<?php
if (PHP_SAPI !== 'cli') exit;
chdir(dirname(__DIR__));
if (!in_array($argv[1] ?? '', ['index','contact','about','websites','work','pos','privacy'], true)) exit(1);
$_SERVER['REQUEST_METHOD']='GET';
ob_start();
require $argv[1].'.php';
$html = ob_get_clean();
if (strpos($html, '</html>') === false) exit(1);
$html = preg_replace('~<input type="hidden" name="csrf"[^>]*>|<a href="admin/">Owner admin</a>~', '', $html);
$html = str_replace(['index.php','.php'], ['/',''], $html);
if (!file_put_contents('dist/'.$argv[1].'.html', $html)) exit(1);
