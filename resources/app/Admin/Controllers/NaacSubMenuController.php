<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Naacmenu;
use App\Models\Naacsubmenu;

class NaacSubMenuController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Naac sub menu';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Naacsubmenu);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('sub_name', __('Title'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));

       

        return $grid;
    }

    /**
     * Make a show builder.
     *
     * @param mixed   $id
     * @return Show
     */
    protected function detail($id)
    {
        $show = new Show(Naacsubmenu::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('sub_name', __('Title'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));

       

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
          $form = new Form(new Naacsubmenu);

             $form->text('sub_name','Sub Menu');
            $menu_options = Naacmenu::where('status','=','1')->pluck('menu_name', 'id');
              $form->select('menu','Menu')->options($menu_options);
               $form->file('naac_pdf','Pdf File')->move('naac')->removable();
                $form->text('link','Link');
           $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);

          
        
            
        return $form;
    }
}
