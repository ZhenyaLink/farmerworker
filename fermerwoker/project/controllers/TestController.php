<?php
namespace Project\Controllers;

use Core\Controller;

class TestController extends Controller
{
    public function index($var1, $var2)
    {
        $this->title = "Test Page";
        return $this->render('test/index', [
            'var1' => $var1,
            'var2' => $var2
        ]);
    }
}