<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Teachinglearning;


class TeachingLearningController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Teaching learning';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Teachinglearning);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('title', __('Title'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));
  $grid->disableCreateButton();

        $grid->actions(function ($actions) {
            $actions->disableDelete();
        });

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
        $show = new Show(Teachinglearning::findOrFail($id));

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
        $form = new Form(new Teachinglearning);
      $form->tab('Content Section', function ($form) {
              $form->display('id', __('ID'));
               $form->text('banner_heading','banner Heading');
           $form->image('banner_image','Banner Image')->move('teaching')->removable();
        
         
          $form->multipleImage('image','Home Image')->move('teaching')->removable();
       $form->text('title',' Title');
       $form->ckeditor('content','Content');

        $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));

        })->tab('Objectives
', function ($form) {
              
         
         $form->text('titletwo',' Title');
       $form->ckeditor('contenttwo','Content');
         


        })->tab('Committees
', function ($form) {
              
         
         $form->text('titlethree',' Title');
       $form->ckeditor('contentthree','Content');
         


        })->tab('Activities
', function ($form) {
              
         
         $form->text('titlefour',' Title');
       $form->ckeditor('contentfour','Content');
         


        })->tab('Contact Us
', function ($form) {
              
         
         $form->text('name',' Nmae');
         $form->text('designation',' Designation');
         $form->ckeditor('address',' Address');
         $form->text('email',' Email');
         $form->text('phone',' Phone');
      
       

        });
        
        
        
        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/teaching/'.$form->model()->id.'/edit');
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
