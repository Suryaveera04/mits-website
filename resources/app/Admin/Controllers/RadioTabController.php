<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

use App\Models\Radiotab;

class RadioTabController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Radio Tab';
    
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Radiotab);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('name', __('Title'));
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
        $show = new Show(Radiotab::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('name', __('Title'));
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
          $form = new Form(new Radiotab);

           $form->text('name', 'Tab Name');
            $form->ckeditor('content', 'Content');
          
           $form->display('created_at', __('Created At'));
           $form->display('updated_at', __('Updated At'));
        
            
        return $form;
    }
}
