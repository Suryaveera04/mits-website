<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Ugchome;

class UgcAutonomousExamController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Ugc home';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Ugchome);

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
        $show = new Show(Ugchome::findOrFail($id));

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
        $form = new Form(new Ugchome);

        

            $form->display('id', __('ID'));
            $form->text('banner_heading', __('Banner Heading'));
            $form->image('banner_image', __('Banner Image'))->move('ugc')->removable();
            
             $form->divider('Home Page Content');
            $form->ckeditor('home_content', __('Home Page Content'));
          
             $form->divider('Examination Process');
            $form->file('exm_pdf', __('Examination Process Pdf'))->move('ugc')->removable();
           
           $form->divider('Student Rolls');
            $form->file('student_pdf', __('Student Rolls Pdf'))->move('ugc')->removable();
           
            $form->divider('Event Calendar');
            $form->file('event_pdf', __('Event Calendar Pdf'))->move('ugc')->removable();
        
        
            $form->divider('Contact us');
             $form->text('cont_name', __('Name'));
             $form->text('cont_designation','Designation');
             $form->ckeditor('cont_address', __('Address'));
             $form->text('cont_phone', __('Phone'));
             $form->text('cont_email', __('Email'));
        
        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/ugchome/'.$form->model()->id.'/edit');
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
