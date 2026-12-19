<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Studentclubhomecontent;

class StudentClubHomeContentController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Student club';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Studentclubhomecontent);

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
        $show = new Show(Studentclubhomecontent::findOrFail($id));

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
        $form = new Form(new Studentclubhomecontent);

        $form->tab('Content Section', function ($form) {

            $form->display('id', __('ID'));
            $form->text('banner_heading', __('Banner Title'));
            $form->image('banner_image', __('Banner Image'))->move('sac')->removable();
            $form->text('title','Title');
            $form->ckeditor('content', __('Content'));
            $form->display('created_at', __('Created At'));
            $form->display('updated_at', __('Updated At'));

        })->tab('Pdf for all three button', function ($form) {

            $form->divider('Pdf One');

              $form->file('pdf_one', __('Pdf  '))->move('sac')->removable();
              $form->text('titleone', __(' Title'));
              
               $form->divider('Pdf Two');
              $form->file('pdf_two', __('Pdf'))->move('sac')->removable();
              $form->text('titletwo', __(' Title'));
              
               $form->divider('Pdf Three');
              $form->file('pdf_three', __('Pdf'))->move('sac')->removable();
              $form->text('titlethree', __(' Title'));

        });
        
        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/studentclubhome/'.$form->model()->id.'/edit');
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
