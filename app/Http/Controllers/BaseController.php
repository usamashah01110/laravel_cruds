<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BaseController extends Controller
{
    protected $model;
    protected $folder_path;

    protected $title;

    public function __construct($model, $folder_path, $title)
    {
        $this->model = $model;
        $this->folder_path = $folder_path;
        $this->title = $title;
    }

    public function index(){
        $records = $this->model->paginate(10);
        $title = "<h1>All {$this->title}</h1>";
        return view ($this->folder_path.'.index', compact('records', 'title'));
    }

    public function create(){
        $title = "<h1>Create {$this->title}</h1>";

        return view ($this->folder_path.'.create', compact('title'));
    }
}
