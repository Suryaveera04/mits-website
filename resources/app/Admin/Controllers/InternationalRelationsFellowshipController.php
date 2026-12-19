<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Fellowship;

class InternationalRelationsFellowshipController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Fellowship';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Fellowship);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('heading', __('Title'));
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
        $show = new Show(Fellowship::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('heading', __('Title'));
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
        $form = new Form(new Fellowship);

        $form->tab('Content Section', function ($form) {

           
           $form->divider('Content One');
            $form->text('title', __('Title '));
             $form->ckeditor('content', __('Content '));
             $form->divider('Content Two');
           $form->text('title_two', __('Title '));
             $form->ckeditor('content_two', __('Content '));
           
            $form->divider('UIF Programme');
             $form->text('pdf_title', __('Title '));
             $form->file('pdfFile','Pdf')->move('fellowship')->removable();
             
             $form->divider('QS');
             $form->text('qs_title', __('Title '));
             $form->file('qs_pdf','Pdf')->move('fellowship')->removable();

        })->tab('Web link', function ($form) {

           $form->text('link_title', __('Title '));

          $form->text('link', __('Link '));
           
        })->tab(' Coordinators', function ($form) {

          
          $form->text('name', __('Name '));
           $form->text('gmail', __('Gmail '));
            $form->text('office_mail', __('Office mail'));
           
        });
        
        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/fellowship/'.$form->model()->id.'/edit');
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
