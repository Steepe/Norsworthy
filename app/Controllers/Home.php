<?php

namespace App\Controllers;

/** The home page is the CMS page with the slug "home". */
class Home extends Site
{
    public function index()
    {
        return $this->page('home');
    }
}
