<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Antiplagiarism;

class AntiPlagiarismController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Anti-plagiarism';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Antiplagiarism);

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
        $show = new Show(Antiplagiarism::findOrFail($id));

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
        $form = new Form(new Antiplagiarism);

        $form->tab('Content Section', function ($form) {
            $form->display('id', __('ID'));
            $form->text('banner_heading', __('Banner Title'));
            $form->image('banner_image', __('Banner Image'))->move('antiplag')->removable();
            $form->text('title','Title');
            $form->ckeditor('content', __('Content'));
             $form->divider('Download Pdf');
             $form->text('titleone','Title One');
            $form->file('pdfone', __('Pdf File One'))->move('antiplag')->removable();
             $form->text('titletwo','Title Two');
            $form->file('pdftwo', __('Pdf File Two'))->move('antiplag')->removable();
        })->tab('Sidebar Section', function ($form) {
            $form->divider('Contact Details');
            $form->text('name', 'Name');
            $form->text('designation', 'Designation');
            $form->ckeditor('address', 'Address');
            $form->text('phone', 'Phone');
            $form->text('email', 'E Mail');

        });
        
        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/antiplagiarism/'.$form->model()->id.'/edit');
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
