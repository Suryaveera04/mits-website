<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Ibm;

class IbmController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Ibm';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Ibm);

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
        $show = new Show(Ibm::findOrFail($id));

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
        $form = new Form(new Ibm);

        $form->tab('About us', function ($form) {

            $form->display('id', __('ID'));
            $form->text('banner_heading', __('Banner Title'));
            $form->image('banner_image', __('Banner Image'))->move('innovation')->removable();
           $form->multipleImage('image','Slider multiple image')->move('innovation')->removable();
            $form->text('title', __('Title'));
           $form->ckeditor('content', __('Cotent'));
            $form->display('created_at', __('Created At'));
            $form->display('updated_at', __('Updated At'));

        })->tab('IBM-DB2', function ($form) {

              $form->text('titletwo', __('Title'));
              $form->ckeditor('contenttwo', __('Cotent'));
           
        })->tab('IBM-RAD', function ($form) {

             $form->text('titlethree', __('Title'));
              $form->ckeditor('contentthree', __('Cotent'));
           
        })->tab('IBM-LOTUS', function ($form) {

              $form->text('titlefour', __('Title'));
              $form->ckeditor('contentfour', __('Cotent'));
           
        })->tab('IBM-RFT', function ($form) {

              $form->text('titlefive', __('Title'));
              $form->ckeditor('contentfive', __('Cotent'));
           
        })->tab('IBM-TDS', function ($form) {

             
               $form->text('titlesix', __('Title'));
              $form->ckeditor('contentsix', __('Cotent'));
            
           
        })->tab('IBM-WID', function ($form) {

             
               $form->text('titleseven', __('Title'));
              $form->ckeditor('contentseven', __('Cotent'));
            
           
        })->tab('Contact us', function ($form) {

             
              $form->text('name', 'Name');
              $form->text('designation', 'Designation');
              $form->ckeditor('address', 'Address');
             $form->text('phone', 'Phone');
            $form->text('email', 'E Mail');
           
        });
        
        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/ibm/'.$form->model()->id.'/edit');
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
