<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Fundedprogram;

class FundedprogramController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Funded Programes Organized';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Fundedprogram);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('nameOfCoordinator', __('Name of the Coordinator'));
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
        $show = new Show(Fundedprogram::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('nameOfCoordinator', __('Name of the Coordinator'));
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
        $form = new Form(new Fundedprogram);

        $form->display('id', __('ID'));
       
        $form->ckeditor('content','Content');
        // $form->text('department','Department');
        // $form->text('nameOfCoordinator','Name of the Coordinator');
        // $form->text('titleOfSeminar','Title of the Seminar/conference/workshop etc.');
        // $form->text('typeOfProgram','Type of program');
        // $form->text('nationality','National/International');
        // $form->text('programDates','Program Dates');
        // $form->text('refNumber','Ref. No.');
        // $form->text('amount','Amount (Rs.)');
        // $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);

        $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));
 $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/fundedprogram/'.$form->model()->id.'/edit');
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
