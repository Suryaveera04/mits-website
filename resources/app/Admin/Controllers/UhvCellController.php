<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Uhv;


class UhvCellController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Uhv';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Uhv);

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
        $show = new Show(Uhv::findOrFail($id));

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
        $form = new Form(new Uhv);

        $form->display('id', __('ID'));
            $form->text('banner_heading', __('Banner Heading'));
              $form->image('banner_image', __('Banner Image'))->move('uhv')->removable();
              $form->divider('Content one');
              $form->text('title','Title');
             $form->ckeditor('content', __('Content'));
             $form->divider('Content two');
             $form->text('titletwo','Title');
             $form->ckeditor('contenttwo', __('Content'));
             
              $form->divider('Four Pdf');
              $form->text('pdftitleone','Pdf Title one');
               $form->file('pdfFileone','First  pdf')->move('uhv')->removable();
               $form->text('pdftitletwo','Pdf Title Two');
               $form->file('pdfFiletwo','Second  pdf')->move('uhv')->removable();
               $form->text('pdftitlethree','Pdf Title Three');
                $form->file('pdfFilethree','Third  pdf')->move('uhv')->removable();
                $form->text('pdftitlefour','Pdf Title Four');
               $form->file('pdfFilefour','Fourth  pdf')->move('uhv')->removable();
         
            $form->divider('Contact Us');

             $form->text('name', __('Name'));
             $form->text('designation','Designation');
             $form->ckeditor('address', __('Address'));
             $form->text('phone', __('Phone'));
             $form->text('email', __('Email'));
             
        
       
        

        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/uhv/'.$form->model()->id.'/edit');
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