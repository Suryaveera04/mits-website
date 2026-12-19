<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Sdc;
use App\Models\Cellevent;

class SdcController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Sdc';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Sdc);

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
        $show = new Show(Sdc::findOrFail($id));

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
        $form = new Form(new Sdc);

        $form->display('id', __('ID'));
            $form->text('banner_heading', __('Banner Heading'));
              $form->image('banner_image', __('Banner Image'));
              $form->text('heading','Headline');
             $form->ckeditor('content', __('Home page content'));
          
            $form->divider('Contact Us');

             $form->text('cont_name', __('Name'));
             $form->text('cont_designation','Designation');
             $form->ckeditor('cont_address', __('Address'));
             $form->text('cont_phone', __('Phone'));
             $form->text('cont_email', __('Email'));
             
           $form->divider(' Card Content ');
           
               $form->text('card_heading_one', __(' Card one Heading'));
               $form->image('card_image_one', __('Card one Image'));
               $form->ckeditor('card_content_one', __('Content One'));
               
               $form->text('card_heading_two', __(' Card two Heading'));
               $form->image('card_image_two', __('Card two Image'));
               $form->ckeditor('card_content_two', __('Content two'));
               
            $form->divider('Event');
             $form->ckeditor('evt', __('Event'));
            // $upcomingevent = Cellevent::all()->where('status','=','1')->pluck('title', 'id');
            // $form->multipleSelect('event','Events')->options($upcomingevent);
     
       
       
        $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));

        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/sdc/'.$form->model()->id.'/edit');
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