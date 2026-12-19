<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Nptel;


class NptelController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Nptel';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Nptel);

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
        $show = new Show(Nptel::findOrFail($id));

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
        $form = new Form(new Nptel);
      $form->tab('Content Section', function ($form) {
              $form->display('id', __('ID'));
               $form->text('banner_heading','Banner Heading');
           $form->image('banner_image','Banner Image')->move('nptel')->removable();
        $form->divider('About section');
            $form->text('title','Title');
             $form->ckeditor('content','Content');

        $form->divider('Contact Details');
         $form->text('name',' Nmae');
         $form->text('designation',' Designation');
         $form->ckeditor('address',' Address');
         $form->text('email',' Email');
         $form->text('phone',' Phone');
        
        $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));

        })->tab('Committees', function ($form) {

              
         
       $form->table('committees', function ($table) {
    $table->text('name');
    $table->text('designation');
    
});
    
        })->tab('Achivment', function ($form) {

              
         
         $form->text('titleachivment',' Title');
       $form->ckeditor('contentachivement','Content');
         


        })->tab('Link', function ($form) {

              
         $form->divider('Quick Link');
  $form->morphMany('quicklink', function (Form\NestedForm $form) {
    $form->text('title');
    $form->file('pdf');
    $form->text('link');
    });
    $form->divider('Other Link');
         $form->table('otherlink', function ($table) {
    $table->text('title');
    $table->text('link');
      
       

        });
});
        
        
        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/nptel/'.$form->model()->id.'/edit');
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
