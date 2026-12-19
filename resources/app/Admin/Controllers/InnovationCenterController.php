<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Innovation;

class InnovationCenterController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Innovation';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Innovation);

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
        $show = new Show(Innovation::findOrFail($id));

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
        $form = new Form(new Innovation);

        $form->tab('About us', function ($form) {

            $form->display('id', __('ID'));
            $form->text('banner_heading', __('Banner Title'));
            $form->image('banner_image', __('Banner Image'))->move('innovation')->removable();
            $form->multipleImage('image','Slider multiple image')->move('innovation')->removable();
            $form->text('title', __('Title'));
            $form->ckeditor('content', __('Cotent'));
            $form->display('created_at', __('Created At'));
            $form->display('updated_at', __('Updated At'));

        })->tab('MITS Build', function ($form) {

              $form->text('buildtitle', __('Title'));
              $form->file('build_pdf', __('Pdf File'))->move('innovation')->removable();
           
        })->tab('Innovation and Incubation Center', function ($form) {

              $form->text('inotitle', __('Title'));
              $form->ckeditor('inocontent', __('Cotent'));
           
        })->tab('Projects', function ($form) {

              $form->ckeditor('projectcontent', __('Cotent'));
           
        })->tab('Achievements', function ($form) {

              $form->text('formstitle', __('Title'));
              $form->ckeditor('formscontent', __('Cotent'));
           
        })->tab('IIc', function ($form) {

              $form->text('iictitle', __('Title'));
              $form->ckeditor('iiccontent', __('Content'));
           
        })->tab('Events', function ($form) {

              $form->text('eventtitle', __('Title'));
              $form->ckeditor('eventcontent', __('Cotent'));
           
        })->tab('Contact us', function ($form) {

             
              $form->text('name', 'Name');
              $form->text('designation', 'Designation');
              $form->ckeditor('address', 'Address');
             $form->text('phone', 'Phone');
            $form->text('email', 'E Mail');
           
        });
        
        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/innovationcenter/'.$form->model()->id.'/edit');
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
