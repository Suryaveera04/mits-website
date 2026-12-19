<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Grc;


class GrcCellController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Grc';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Grc);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('title', __('Title'));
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
        $show = new Show(Grc::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('title', __('Title'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));

      $show->panel()->tools(function ($tools) {
            $tools->disableList();
            $tools->disableDelete();
        });
        
        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new Grc);

        $form->display('id', __('ID'));
            $form->text('banner_heading', __('Banner Heading'));
              $form->image('banner_image', __('Banner Image'))->move('grc')->removable();
              $form->text('title','Title');
             $form->ckeditor('content', __('Content'));
           
          
            $form->divider('Contact Us one');

             $form->text('name', __('Name'));
             $form->text('designation','Designation');
             $form->ckeditor('address', __('Address'));
             $form->text('phone', __('Phone'));
             $form->text('email', __('Email'));
             
             $form->divider('Contact Us Two');

             $form->text('nametwo', __('Name'));
             $form->text('designationtwo','Designation');
             $form->ckeditor('addresstwo', __('Address'));
             $form->text('phonetwo', __('Phone'));
             $form->text('emailtwo', __('Email'));
             
        
       
        

        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/grc/'.$form->model()->id.'/edit');
        });

        $form->tools(function (Form\Tools $tools) {
            $tools->disableDelete();
            $tools->disableList();
        });

        $form->disableCreatingCheck(true);
        $form->disableEditingCheck(true);
        $form->disableViewCheck(true);
        $form->disableReset();

        return $form;
    }
}