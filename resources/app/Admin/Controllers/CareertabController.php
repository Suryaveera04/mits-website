<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Careertab;

class CareertabController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Career';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Careertab);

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
        $show = new Show(Careertab::findOrFail($id));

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
        $form = new Form(new Careertab);
       $form->tab('Content', function ($form) {   
        $form->display('id', __('ID'));
        $form->divider();
        $form->ckeditor('title','Title');
        $form->ckeditor('content','Content');
        $form->divider('What We Do here Section');
        $form->text('sectionTwoHeading','Heading');
        $form->image('sectionTwoBGImage','Background Image')->move('career')->removable();
        $form->divider('Why MITS Section');
        $form->text('sectionThreeHeading','Heading');
        $form->divider();
        $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));
           })->tab('Contact Us', function ($form) {   
              $form->text('cnttitle', 'Title')->default('Contact Us');
              $form->text('name', 'Name');
             $form->text('design', 'Designation');
             $form->ckeditor('address', 'Address');
             $form->text('phone', 'Phone');
             $form->text('fax', 'Fax');
             $form->text('email', 'Email');
            
        });
        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/career/'.$form->model()->id.'/edit');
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
