<?php

namespace App\Admin\Controllers;

use App\Http\Controllers\Controller;
use Encore\Admin\Controllers\Dashboard;
use Encore\Admin\Layout\Column;
use Encore\Admin\Layout\Content;
use Encore\Admin\Layout\Row;
use Encore\Admin\Admin;
class HomeController extends Controller
{
   public function index(Content $content)
    {
        return $content
            ->title('Dashboard')
            // ->description('Description...')
             ->row(Dashboard::title());
            // ->row(function (Row $row) {

            //     $row->column(0, function (Column $column) {
            //         $column->append(Dashboard::title());
            //     });

               
            // });
    }
}
