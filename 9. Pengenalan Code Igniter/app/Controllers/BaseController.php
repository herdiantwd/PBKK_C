<?php
namespace App\Controllers;
abstract class BaseController extends \CodeIgniter\Controller
{
    protected $helpers = ['url', 'form', 'store'];
}
