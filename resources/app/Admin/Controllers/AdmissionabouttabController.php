<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Admissionabouttab;

class AdmissionabouttabController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Admission About Tab';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Admissionabouttab);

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
        $show = new Show(Admissionabouttab::findOrFail($id));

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
        $form = new Form(new Admissionabouttab);

        $form->display('id', __('ID'));
        $form->divider();
        $form->text('title','Title');
        $form->ckeditor('content','Content');
        $form->text('rightContactBoxHeading','Right Contact Box Heading');
        $form->text('rightContactBoxEmail','Right Contact Box Email');
        $form->text('rightContactBoxMobile','Right Contact Box Mobile');
        $form->text('rightContactBoxPhone','Right Contact Box Phone');
        $form->text('rightAdmissionBoxHeading','Right Admission Box Heading');
        $form->file('rightAdmissionBoxFormFile','Right Admission Box Form')->move('admission')->removable();
        $form->divider('UG Fee Structur Table Section');
        $form->text('sectionTwoHeading','Heading');
        $form->text('sectionTwoSubHeading','Sub Heading');
        $form->divider('PG  Fee Structur Table Section');
        $form->text('sectionThreeHeading','Heading');
        $form->text('sectionThreeSubHeading','Sub Heading');
        $form->divider();
        $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));

        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/admissionabouttab/'.$form->model()->id.'/edit');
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
