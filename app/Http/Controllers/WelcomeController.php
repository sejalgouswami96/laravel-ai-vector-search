<?php

namespace App\Http\Controllers;

class WelcomeController extends Controller
{
    public function index()
    {
        $strg = ['abc','abdef','abghi'];
        $data = $this->hello($strg);
        print_r($data);
        exit;
    }
    function hello($strg)
    {
        if(empty($strg))
        {
            return "string is empty";
        }
        $subst = $strg[0];
        foreach($strg as $value)
        {
            while(strpos($value, $subst) !== 0)
            {
                $subst = substr($subst, 0, -1);
            }
            if(empty($subst))
            {
                return "No common prefix";
            }
        }
        return $subst;
    }
}
