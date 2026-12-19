<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Innovationtab;

class InnovationTabController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Innovation tab';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Innovationtab);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('tab_name', __('Title'));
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
        $show = new Show(Innovationtab::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('tab_name', __('Title'));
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
          $form = new Form(new Innovationtab);

             $form->text('tab_name','Tab');
             $form->ckeditor('content','Content');
            
           $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);

          
        
            
        return $form;
    }
}
