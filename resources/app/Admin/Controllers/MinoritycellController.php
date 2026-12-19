<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Minoritycell;

class MinoritycellController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Minority Cell';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Minoritycell);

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
        $show = new Show(Minoritycell::findOrFail($id));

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
        $form = new Form(new Minoritycell);

        $form->tab('Content Section', function ($form) {

            $form->display('id', __('ID'));
            $form->text('titleBanner', __('Banner Title'));
            $form->image('bannerImage', __('Banner Image'))->move('icc')->removable();
            $form->text('title','Title');
            $form->ckeditor('content', __('Content'));
            $form->display('created_at', __('Created At'));
            $form->display('updated_at', __('Updated At'));

        })->tab('Sidebar Section', function ($form) {

            $form->divider('Contact Details');

            $form->text('cnt_heading', 'Heading');
            $form->text('cnt_name', 'Name');
            $form->text('cnt_designation', 'Designation');
            $form->text('cnt_institute', 'Institute');
            $form->ckeditor('cnt_address', 'Address');
            $form->text('cnt_phone', 'Phone');
            $form->text('cnt_email', 'E Mail');

        });
        
        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/minoritycell/'.$form->model()->id.'/edit');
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
